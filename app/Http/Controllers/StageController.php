<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\SafeHub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The three Stage Inspector drawers from the journey map:
 *
 *   stage_detail_modal_screen_previews_handover_journey  -> stage 6
 *   stage_2_detail_modal_whatsapp_discovery_claim_hiba   -> stage 2
 *   stage_3_detail_modal_safe_handover_hub_map_hiba      -> stage 3
 *
 * Every drawer is a page at /handovers/{handover}/stage/{n} so it can be
 * opened directly, deep-linked from the journey map and re-loaded safely.
 * The design's stepper is the navigation between them.
 */
class StageController extends Controller
{
    /** Stage copy, mirroring the three design files. */
    private const STAGES = [
        1 => ['label' => 'Stage 1: 60s Form', 'title' => '60-Second Gift Creation & Ward Broadcast', 'bn' => 'উপহার প্রকাশ ও ওয়ার্ড ব্রডকাস্ট'],
        2 => ['label' => 'Stage 2: WhatsApp Claim Link', 'title' => 'WhatsApp Discovery & Dignified Claim', 'bn' => 'মর্যাদা ও এনক্রিপ্টেড উপহার গ্রহণ', 'sub' => 'প্রকাশ্য দারিদ্র্য ঘোষণা বা ভিক্ষার বিব্রতকর পরিস্থিতি ব্যতীত সম্পূর্ণ গোপন ও সুরক্ষিত দাবি লিঙ্ক'],
        3 => ['label' => 'Stage 3: Safe Hub', 'title' => 'Safe Handover Hub & Micro-Spot Selection', 'bn' => 'নিরাপদ হস্তান্তর কেন্দ্র নির্ধারণ', 'sub' => 'পারস্পরিক সম্মতিতে নিরাপদ পাবলিক স্পট ও সুনির্দিষ্ট টেবিল নির্বাচন'],
        4 => ['label' => 'Stage 4: 6-Digit Pass', 'title' => 'Time Slot & 6-Digit Verification Key', 'bn' => 'সময় নির্ধারিত ও এনক্রিপ্টেড ৬-সংখ্যার কী তৈরি'],
        5 => ['label' => 'Stage 5: Rendezvous', 'title' => 'Micro-Location Rendezvous & Dignity Check', 'bn' => 'সাক্ষাৎ ও মর্যাদা যাচাই'],
        6 => ['label' => 'Stage 6: Dual Verify', 'title' => 'Dual Verification (PIN & QR)', 'bn' => 'চূড়ান্ত যাচাইকরণ', 'sub' => 'দ্বিস্তর যাচাইকরণ • কোড স্ক্যান অথবা পিন প্রবেশ'],
        7 => ['label' => 'Stage 7: Gratitude', 'title' => 'Civic Closure & Community Gratitude Wall', 'bn' => 'কৃতজ্ঞতা জানিয়ে হস্তান্তর সম্পন্ন'],
    ];

    public function show(Request $request, Handover $handover, string $stage): View|RedirectResponse
    {
        // The route hands us the raw segment ("1".."7"); a non-numeric slug used
        // to hit a TypeError and return 500 instead of a clean 404.
        abort_unless(ctype_digit($stage) && isset(self::STAGES[(int) $stage]), 404);
        $stage = (int) $stage;
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true),
            403,
            'This handover pass belongs to a different neighbour.'
        );

        abort_unless(isset(self::STAGES[$stage]), 404);

        $handover->load(['listing.giver.ward', 'donor.ward', 'recipient', 'mediator', 'safeHub.ward', 'gratitudeNote']);

        // Only the three designed drawers exist; the others fall back to the
        // journey map rather than inventing a screen nobody specified.
        if (! in_array($stage, [2, 3, 6], true)) {
            return redirect()->route('handovers.journey', $handover);
        }

        $hub = $handover->safeHub;
        $spot = $handover->micro_spot_decal
            ? '#'.ltrim(ltrim($handover->micro_spot_decal, '#'), '0')
            : '#4';

        // Recipient-side: the code belongs to the donor until the exchange is
        // verified, so the drawer reflects whoever is looking.
        $isDonor = $user->id === $handover->donor_id;
        $isRecipient = $user->id === $handover->recipient_id;
        $code = (string) $handover->verification_pin;

        return view('pages.handovers.stage', [
            'handover' => $handover,
            'stage' => $stage,
            'stages' => self::STAGES,
            'hub' => $hub,
            'spot' => $spot,
            'code' => $code,
            'isDonor' => $isDonor,
            'isRecipient' => $isRecipient,
            'stewards' => $this->stewardsFor($hub),
            'claimed' => $handover->status !== 'scheduled',
        ]);
    }

    /**
     * "Advance to next stage" — stage 3 steps into the real pass (PIN for the
     * donor, scanner for the recipient), stage 6 runs the verification.
     */
    public function advance(Request $request, Handover $handover, string $stage): RedirectResponse
    {
        abort_unless(ctype_digit($stage), 404);
        $stage = (int) $stage;
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true),
            403
        );

        if ($stage === 3) {
            return $user->id === $handover->recipient_id
                ? redirect()->route('handovers.scan', $handover)
                : redirect()->route('handovers.pin', $handover);
        }

        if ($stage === 6) {
            return $user->id === $handover->recipient_id
                ? redirect()->route('handovers.scan', $handover)
                : redirect()->route('handovers.pin', $handover);
        }

        return redirect()->route('handovers.journey', $handover);
    }

    /**
     * Anonymous "pass this gift on" link — the WhatsApp claim screen.
     * The signed URL is what a neighbour forwards into a ward group.
     */
    public function pass(Request $request, Handover $handover): View
    {
        $hub = $handover->safeHub;

        return view('pages.listings.pass', [
            'handover' => $handover,
            'listing' => $handover->listing,
            'hub' => $hub,
            'claimUrl' => $request->fullUrl(),
        ]);
    }

    private function stewardsFor(?SafeHub $hub): int
    {
        if (! $hub) {
            return 0;
        }

        return \App\Models\User::where('is_active_mediator', true)
            ->whereHas('ward', fn ($q) => $q->where('id', $hub->ward_id))
            ->count();
    }
}
