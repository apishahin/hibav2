<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Support\HandoverPolicy;
use App\Support\Handovers;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HandoverController extends Controller
{
    /**
     * The 6-digit verification screen from
     * recipient_handover_pin_verification_rabindra_sarobar.
     */
    public function pin(Request $request, Handover $handover): View
    {
        $this->authorizeParticipant($request, $handover);

        $handover->load(['listing.giver', 'donor', 'recipient', 'safeHub.ward']);

        return view('pages.handovers.pin', [
            'handover' => $handover,
            'hub' => $handover->safeHub,
            'code' => $handover->verification_pin,
        ]);
    }

    /**
     * Verify submitted PIN digits. On success the blueprint's
     * Handover::verifyWithPin() awards karma and completes the listing.
     */
    public function verify(Request $request, Handover $handover): RedirectResponse
    {
        // Entering the code completes the swap between two parties. A mediator can open
        // the screen and read the status, but cannot close someone else's handover with
        // a code they were never shown.
        abort_unless(
            in_array($request->user()->id, [$handover->donor_id, $handover->recipient_id], true),
            403,
            'Only the donor or the recipient can enter the handover code.'
        );

        $validated = $request->validate([
            'pin' => ['required', 'string', 'size:6'],
        ]);

        if (! $handover->verifyWithPin($validated['pin'])) {
            return redirect()
                ->route('handovers.pin', $handover)
                ->withErrors(['pin' => 'ভুল ৬-সংখ্যার কোড। দাতার স্ক্রিন থেকে কোডটি পুনরায় দেখে নিন।']);
        }

        return redirect()
            ->route('handovers.success', $handover)
            ->with('status', 'হস্তান্তর সফলভাবে সম্পন্ন হয়েছে।');
    }

    /**
     * Donor QR pass scanner — screen from
     * scan_donor_qr_code_rabindra_sarobar_table_4.
     *
     * The real QR payload lives in handovers.qr_auth_token. In the design the
     * pass is already recognised (the sheet is open), so the matched state is
     * rendered from the stored token; a mismatch or an already-verified
     * handover sends the neighbour back to the PIN keypad.
     */
    public function scan(Request $request, Handover $handover): View|RedirectResponse
    {
        $this->authorizeParticipant($request, $handover);

        // Only scheduled passes can be scanned; finished ones go to the receipt.
        if ($handover->status === 'verified') {
            return redirect()->route('handovers.success', $handover);
        }

        $handover->load(['listing', 'donor', 'recipient', 'mediator', 'safeHub.ward']);

        // ধাপ E: the token used to default to the stored one, so the page *always* claimed
        // "QR Code Matched!" without anything having been read. Now the match is only true when a
        // token actually arrives with the request, and a wrong token is a wrong token.
        $scannedToken = trim((string) $request->query('token', ''));
        $matched = $scannedToken !== '' && hash_equals((string) $handover->qr_auth_token, $scannedToken);

        if ($scannedToken !== '' && ! $matched) {
            return redirect()
                ->route('handovers.pin', $handover)
                ->withErrors(['pin' => 'QR পাসটি মেলেনি। ম্যানুয়াল কীপ্যাডে ৬-সংখ্যার কোড লিখুন।']);
        }

        return view('pages.handovers.scan', [
            'handover' => $handover,
            'hub' => $handover->safeHub,
            'matched' => $matched,
            // The 6-digit code is never printed on this screen; the party holding the gift reads
            // it out and this viewer types it. `code` stays for the keypad fallback link only.
            'code' => (string) $handover->verification_pin,
        ]);
    }

    /** Completion + gratitude note screen. */
    public function success(Request $request, Handover $handover): View
    {
        $this->authorizeParticipant($request, $handover);

        $handover->load(['listing.giver', 'donor', 'recipient', 'safeHub.ward']);

        // What this viewer already wrote (or the counterpart wrote), so the
        // composer never offers to publish the same note twice.
        $note = \App\Models\GratitudeNote::with('author')
            ->where('handover_id', $handover->id)
            ->where('author_id', $request->user()->id)
            ->first();

        $counterpartNote = \App\Models\GratitudeNote::with('author')
            ->where('handover_id', $handover->id)
            ->where('author_id', '!=', $request->user()->id)
            ->first();

        return view('pages.handovers.success', compact('handover', 'note', 'counterpartNote'));
    }

    /** "Schedule Handover" for a listing — creates the PIN pass. */
    public function schedule(Request $request, Listing $listing): View|RedirectResponse
    {
        $user = $request->user();

        $existing = Handover::where('listing_id', $listing->id)
            ->where('status', 'scheduled')
            ->first();

        if ($existing) {
            return redirect()->route('handovers.pin', $existing);
        }

        $hubs = SafeHub::with('ward')->get();

        return view('pages.handovers.schedule', compact('listing', 'hubs', 'user'));
    }

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
            'micro_spot_decal' => ['required', 'string', 'max:8'],
            'scheduled_at' => ['required', 'date', 'after:now'],
        ]);

        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $listing->user_id,
            'recipient_id' => $request->user()->id,
            'safe_hub_id' => $validated['safe_hub_id'],
            'micro_spot_decal' => $validated['micro_spot_decal'],
            'scheduled_at' => $validated['scheduled_at'],
            'verification_pin' => (string) random_int(100000, 999999),
            'qr_auth_token' => hash('sha256', $listing->id.now()->timestamp.random_int(1000, 9999)),
            'status' => 'scheduled',
        ]);

        $listing->update(['claim_status' => 'scheduled']);

        return redirect()
            ->route('handovers.pin', $handover)
            ->with('status', 'হস্তান্তরের সময় নির্ধারিত হয়েছে।');
    }

    /**
     * GET /handovers/{id}/reschedule — move a planned handover.
     *
     * Both sides may ask for a new time (the policy says how many times); the form offers the
     * same policy slots as the plan screen, so a reschedule can never land outside the rules
     * the steward set. The deadline follows the new date.
     */
    public function reschedule(Request $request, Handover $handover): View|RedirectResponse
    {
        $this->authorizeParticipant($request, $handover);
        $handover->load(['listing', 'safeHub', 'donor', 'recipient']);

        $policy = HandoverPolicy::all();

        if (! $policy['reschedule_allowed'] || $handover->status !== 'scheduled') {
            return redirect()->route('handovers.pin', $handover)
                ->withErrors(['handover' => 'এই হস্তান্তরের সময় এখন বদলানো যাবে না।']);
        }

        $suggested = now()->addHours($policy['min_notice_hours'])->addHour();

        return view('pages.handovers.reschedule', [
            'handover' => $handover,
            'policy' => $policy,
            'suggested' => $suggested,
            'slots' => HandoverPolicy::slotsFor($suggested),
            'windowLabel' => HandoverPolicy::windowLabel(),
        ]);
    }

    /** POST /handovers/{id}/reschedule — validated against the same policy window. */
    public function rescheduleStore(Request $request, Handover $handover): RedirectResponse
    {
        $this->authorizeParticipant($request, $handover);

        $validated = $request->validate([
            'scheduled_at' => ['required', 'date',
                'after_or_equal:'.HandoverPolicy::earliest()->format('Y-m-d H:i:s'),
                'before_or_equal:'.HandoverPolicy::latest()->format('Y-m-d H:i:s')],
            'note' => ['nullable', 'string', 'max:400'],
        ], [
            'scheduled_at.after_or_equal' => 'অন্তত '.HandoverPolicy::minNoticeHours().' ঘণ্টা পরে একটা সময় দিন।',
            'scheduled_at.before_or_equal' => 'সর্বোচ্চ '.HandoverPolicy::maxDaysAhead().' দিন পর্যন্ত তারিখ দেওয়া যায়।',
        ]);

        [$ok, $message] = Handovers::reschedule(
            $handover,
            \Illuminate\Support\Carbon::parse($validated['scheduled_at']),
            $validated['note'] ?? null,
        );

        return $ok
            ? redirect()->route('handovers.pin', $handover)->with('status', $message)
            : back()->withErrors(['scheduled_at' => $message]);
    }

    private function authorizeParticipant(Request $request, Handover $handover): void
    {
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true),
            403,
            'This handover pass belongs to a different neighbour.'
        );
    }
}
