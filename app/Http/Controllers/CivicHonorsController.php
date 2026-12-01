<?php

namespace App\Http\Controllers;

use App\Models\CivicClaim;
use App\Models\DeliveryAddress;
use App\Models\User;
use App\Support\CivicHonors;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Civic Honors & Mediator Kit — screen from
 * civic_certificate_handover_mediator_card_modal.
 */
class CivicHonorsController extends Controller
{
    public function show(Request $request, CivicHonors $honors): View
    {
        $user = $request->user();
        $user->loadMissing(['ward.safeHubs']);

        $honors->forMember($user);

        return view('pages.honors.show', [
            'member' => $user,
            'honors' => $honors,
            'address' => DeliveryAddress::where('user_id', $user->id)
                ->orderByDesc('is_default')
                ->first(),
            'claim' => CivicClaim::where('user_id', $user->id)
                ->latest()
                ->first(),
            'figures' => $honors->figures(),
            'unlocked' => $honors->isUnlocked(),
            'nameFormat' => $request->query('name', 'both'),
        ]);
    }

    /** "Claim & Dispatch Civic Kit" — records the request and returns a tracking code. */
    public function claim(Request $request, CivicHonors $honors): RedirectResponse
    {
        $user = $request->user();
        $honors->forMember($user);

        if (! $honors->isUnlocked()) {
            return back()->withErrors([
                'claim' => 'এই কিট এখনো উন্মুক্ত হয়নি। ২৫টি উপহার শেয়ার করলে বা Gold স্তরে পৌঁছালে পাওয়া যাবে।',
            ]);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:certificate,mediator_card'],
            'name_format' => ['required', 'in:both,bn,en'],
            'claim_method' => ['required', 'in:courier,hub'],
        ]);

        $claim = CivicClaim::create([
            'user_id' => $user->id,
            'type' => $validated['type'],
            'reference' => CivicClaim::nextReference($validated['type']),
            'name_format' => $validated['name_format'],
            'claim_method' => $validated['claim_method'],
            'status' => $validated['claim_method'] === 'courier' ? 'dispatched' : 'pending',
            'tracking_code' => 'DH-'.random_int(1000, 9999),
            'claimed_at' => now(),
        ]);

        return redirect()
            ->route('honors.show')
            ->with('status', "কিট গ্রহণ নিশ্চিত হয়েছে। ট্র্যাকিং: {$claim->tracking_code}");
    }

    /**
     * "Download High-Res PDF" — printable certificate.
     *
     * The design's button is a placeholder alert; this renders a real
     * print-optimised page the browser can save as PDF.
     */
    public function certificate(Request $request, CivicHonors $honors): Response
    {
        $user = $request->user();
        $user->loadMissing('ward');
        $honors->forMember($user);

        return response()
            ->view('pages.honors.certificate', [
                'member' => $user,
                'honors' => $honors,
                'figures' => $honors->figures(),
                'nameFormat' => $request->query('name', 'both'),
            ])
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    /**
     * gold_community_pillar_milestone_civic_recognition
     *
     * The member's civic ladder. The XP on this screen is derived from their own
     * contribution count rather than the design's sample figures, so the bar and
     * the "remaining XP" line can never contradict the profile.
     */
    public function milestone(Request $request): View
    {
        return view('pages.honors.milestone', [
            'member' => $request->user(),
        ]);
    }

    /**
     * mediator_pass_card_reverse_civic_charter
     *
     * The back of the physical pass: the five mediator obligations and the
     * civic trust serial. Reached from the "Preview Back" banner on the card.
     */
    public function cardReverse(Request $request, CivicHonors $honors): View
    {
        return view('pages.honors.card-reverse', [
            'honors' => $honors->forMember($request->user()),
        ]);
    }
}
