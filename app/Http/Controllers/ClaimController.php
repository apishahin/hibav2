<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * recipient_gift_claim_from_whatsapp_link
 *
 * A neighbour taps a forwarded WhatsApp link and lands here without an
 * account wall. Everything the design promises is kept: no phone number is
 * collected, no income proof is asked for, and the claim needs one tap —
 * so this screen is reachable by guests as well as members.
 */
class ClaimController extends Controller
{
    public function show(Request $request, Listing $listing): View
    {
        $listing->load(['giver.ward', 'safeHub.ward']);

        $user = $request->user();

        $isGiver = $user && $user->id === $listing->user_id;

        $existing = $user
            ? GiftRequest::where('listing_id', $listing->id)->where('requester_id', $user->id)->first()
            : null;

        $handover = $user
            ? Handover::where('listing_id', $listing->id)
                ->where(fn ($q) => $q->where('recipient_id', $user->id)
                    ->orWhere('donor_id', $user->id)
                    ->orWhere('mediator_id', $user->id))
                ->with('safeHub')
                ->latest('id')
                ->first()
            : null;

        return view('pages.listings.pass', [
            'listing' => $listing,
            'giver' => $listing->giver,
            'hub' => $listing->safeHub ?? $handover?->safeHub,
            'handover' => $handover,
            'existing' => $existing,
            'isGiver' => $isGiver,
            'claimUrl' => $request->fullUrl(),
        ]);
    }

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            // Send the neighbour through registration and straight back here,
            // so the claim is never lost to the sign-up step.
            $request->session()->put('url.intended', $request->headers->get('referer') ?? route('claims.show', $listing));

            return redirect()->route('register')
                ->with('status', 'উপহারটি সংরক্ষিত রাখতে একটি অ্যাকাউন্ট খুলুন — ফোন নম্বর লাগবে না।');
        }

        if ($listing->user_id === $user->id) {
            return back()->withErrors(['claim' => 'আপনি নিজের উপহার গ্রহণ করতে পারবেন না।']);
        }

        if (! $listing->isAvailable() && ! GiftRequest::where('listing_id', $listing->id)->where('requester_id', $user->id)->exists()) {
            return back()->withErrors(['claim' => 'এই উপহারটি ইতিমধ্যে অন্য একজন প্রতিবেশী গ্রহণ করেছেন।']);
        }

        // ধাপ F: the one-tap claim from a shared link creates a request too, so it asks the same
        // question the gift page and the modal ask. Every path, one rule.
        $already = GiftRequest::where('listing_id', $listing->id)->where('requester_id', $user->id)->first();
        $verdict = \App\Support\RequestLimit::check($user, $already);
        if (! $verdict['allowed']) {
            return redirect()
                ->route('claims.show', $listing)
                ->withErrors(['claim' => $verdict['message']]);
        }

        $validated = $request->validate([
            'intended_use' => ['nullable', 'in:self,elderly,student'],
            'message' => ['nullable', 'string', 'max:400'],
        ]);

        GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $user->id],
            [
                'message' => ($validated['message'] ?? null) ?: 'One-tap claim from the shared WhatsApp link.',
                'intended_use' => $validated['intended_use'] ?? null,
                'status' => 'pending',
            ]
        );

        // Reserve the gift straight away: the design's "Dignified Lock".
        // The claiming neighbour becomes the pass holder so the verification
        // code on this screen is a real one, not decoration.
        $listing->update(['claim_status' => 'scheduled']);

        Handover::firstOrCreate(
            ['listing_id' => $listing->id, 'recipient_id' => $user->id],
            [
                'donor_id' => $listing->user_id,
                'safe_hub_id' => $listing->safe_hub_id,
                'micro_spot_decal' => $listing->safeHub?->micro_spots[0]['decal'] ?? '#4',
                'scheduled_at' => now()->addDay()->setTime(16, 0),
                'verification_pin' => (string) random_int(100000, 999999),
                'qr_auth_token' => hash('sha256', $listing->id.now()->timestamp.random_int(1000, 9999)),
                'status' => 'scheduled',
            ]
        );

        return redirect()
            ->route('claims.show', $listing)
            ->with('claimed', true);
    }
}
