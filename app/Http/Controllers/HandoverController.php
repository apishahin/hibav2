<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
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
        $this->authorizeParticipant($request, $handover);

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

    /** Completion + gratitude note screen. */
    public function success(Request $request, Handover $handover): View
    {
        $this->authorizeParticipant($request, $handover);

        $handover->load(['listing.giver', 'donor', 'recipient', 'safeHub']);

        return view('pages.handovers.success', compact('handover'));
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
            'qr_auth_token' => hash('sha256', $listing->id.now()->timestamp.random_int()),
            'status' => 'scheduled',
        ]);

        $listing->update(['claim_status' => 'claimed']);

        return redirect()
            ->route('handovers.pin', $handover)
            ->with('status', 'হস্তান্তরের সময় নির্ধারিত হয়েছে।');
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
