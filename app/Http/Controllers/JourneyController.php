<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Handover Journey Map — screen from
 * handover_journey_map_complete_mutual_aid_flow.
 *
 * The seven stages are template copy in the design; every actor name, hub,
 * micro-spot, PIN, weight and date here is read from the handover row so the
 * same page works for a scheduled pass and for one already verified.
 */
class JourneyController extends Controller
{
    private const STAGES = [
        ['donor', 'edit_note', 'উপহার প্রকাশ ও ওয়ার্ড ব্রডকাস্ট',
            '{ward} এলাকায় উপহারটি প্রকাশিত হয়েছে — ছবি, কোনো টাকার বিনিময় নেই, আর হস্তান্তর হবে প্রকাশ্য জায়গায়।',
            'উপহার প্রকাশ ও {area} অঞ্চলে তাৎক্ষণিক সম্প্রচার',
            ['PWA 60s Form', 'Zero-Money Tag', 'Ward Radius'], 'Donor'],
        ['recipient', 'mark_chat_unread', 'মর্যাদাপূর্ণ দাবি ও যোগাযোগ',
            'ব্যক্তিগত লিংকে দাবি জানানো হয়েছে — প্রকাশ্যে দারিদ্র্য ঘোষণা করতে হয়নি, ফোন নম্বরও দেখা যায়নি।',
            'মর্যাদাপূর্ণ ও পরিচয় গোপন রেখে নিঃসংকোচ দাবি',
            ['NID Verified', 'Zero Phone Reveal', 'Anonymous Bridge'], 'Recipient'],
        ['mediator', 'location_on', 'নিরাপদ স্পট ও অভিভাবক নির্ধারণ',
            'ওয়ার্ড ম্যাপ থেকে {hub} বেছে নেওয়া হয়েছে। নির্ধারিত স্পট {spot} — দিনের আলোয় লোকে চলাচল করে এমন জায়গা।',
            'নিরাপদ উন্মুক্ত স্পট ও দায়িত্বরত ওয়ার্ড অভিভাবক',
            [], 'Mutual Agreement + Mediator'],
        ['donor', 'pin', 'সময় নির্ধারণ ও ৬-সংখ্যার যাচাই কোড',
            '{when} সময় ঠিক হয়েছে। দাতার পাসে কোড তৈরি হয়েছে, যা দিয়েই হস্তান্তর নিশ্চিত হবে।',
            'সময় নির্ধারিত ও এনক্রিপ্টেড ৬-সংখ্যার কী তৈরি',
            [], 'System + Donor'],
        ['mediator', 'handshake', 'একই জায়গায় দেখা ও জিনিস দেখা',
            'দিনের আলোয় {hub} — {spot}। অভিভাবক {mediator} দুজনকে স্বাগত জানাবেন, জিনিসের অবস্থা দুজনে মিলে দেখে নেবেন।',
            'পারস্পরিক মর্যাদা ও কোনোপ্রকার বকশিশহীন পর্যবেক্ষণ',
            ['Parts Inspected', 'Zero Tip Enforced', 'Daylight Safe'], 'Trio Rendezvous'],
        ['recipient', 'qr_code_scanner', 'কোড মিলিয়ে হস্তান্তর নিশ্চিত',
            '{recipient} দাতার QR স্ক্যান করবেন — কোড মিললেই হস্তান্তর নিশ্চিত হয়ে যাবে।',
            'তাত্ক্ষণিক নিশ্চিতকরণ ও হ্যান্ডওভার সমাপন',
            [], 'Recipient'],
        ['recipient', 'favorite', 'ধন্যবাদ ও ইতিবৃত্ত সম্পন্ন',
            '{recipient} ধন্যবাদবার্তা পাঠাবেন; দাতা {donor}-এর নামে জমা হবে কৃতজ্ঞতা।',
            'কৃতজ্ঞতা জানিয়ে হস্তান্তর সম্পন্ন',
            [], 'Community Closure'],
    ];

    /** Replace the copy placeholders with this handover's real values. */
    private function fill(string $copy, Handover $handover, string $hub, string $spot, string $ward): string
    {
        return strtr($copy, [
            '{ward}' => $ward,
            '{area}' => $handover->donor?->area
                ?? $handover->listing?->area
                ?? $handover->safeHub?->ward?->name_en
                ?? '—',
            '{hub}' => $hub,
            '{spot}' => $spot,
            '{when}' => optional($handover->scheduled_at)->format('l g:i A') ?? 'Scheduled',
            '{mediator}' => $handover->mediator?->name
                ?? 'এখনো কেউ নির্ধারিত হননি (not assigned yet)',
            '{recipient}' => $handover->recipient?->name ?? 'the recipient',
            '{donor}' => $handover->donor?->name ?? 'the donor',
        ]);
    }

    public function show(Request $request, Handover $handover): View
    {
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true),
            403,
            'This handover pass belongs to a different neighbour.'
        );

        $handover->load(['listing', 'donor.ward', 'recipient.ward', 'mediator', 'safeHub.ward', 'gratitudeNote']);

        // Older rows stored '#04'; the design prints '#4'. ধাপ E: an unknown spot or ward is
        // printed as an em dash — the journey used to claim "#4 in Dhanmondi Ward 15" for every
        // handover in the country.
        $spot = $handover->micro_spot_decal ? '#'.ltrim(ltrim($handover->micro_spot_decal, '#'), '0') : '—';
        $hub = $handover->safeHub?->name_bn ?? 'community hub';
        $ward = $handover->donor?->ward?->name_en ?? $handover->safeHub?->ward?->name_en ?? '';

        // A verified handover has completed all seven stages; a scheduled one
        // has only cleared the first four (creation, claim, hub, schedule).
        $completed = $handover->status === 'verified' ? 7 : 4;
        $progress = (int) round($completed / 7 * 100);

        $stages = collect(self::STAGES)->values()->map(function (array $stage, int $i) use ($handover, $hub, $spot, $ward, $completed) {
            [$actor, $icon, $title, $copy, $bn, $chips, $badge] = $stage;

            $copy = $this->fill($copy, $handover, $hub, $spot, $ward);

            return [
                'number' => $i + 1,
                'actor' => $actor,
                'icon' => $icon,
                'title' => $title,
                'copy' => $copy,
                'bn' => $this->fill($bn, $handover, $hub, $spot, $ward),
                'chips' => $chips,
                'badge' => $badge,
                'done' => $i < $completed,
            ];
        });

        return view('pages.handovers.journey', [
            'handover' => $handover,
            'stages' => $stages,
            'completed' => $completed,
            'progress' => $progress,
            'spot' => $spot,
            'hub' => $hub,
            'ward' => $ward,
        ]);
    }

    /**
     * "Download Handover Protocol PDF" — the design's button is inert, so this
     * renders the protocol as a print-first page.
     */
    public function protocol(Request $request, Handover $handover): View
    {
        $user = $request->user();
        abort_unless(
            in_array($user->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true),
            403
        );

        $handover->load(['listing', 'donor.ward', 'recipient', 'safeHub']);

        $hub = $handover->safeHub?->name_bn ?? 'community hub';
        // ধাপ E: these two used to fall back to "#4" and "Dhanmondi Ward 15" — a printed protocol
        // for a handover in Cumilla said Dhanmondi. An unknown spot is an em dash, not a guess.
        $spot = $handover->micro_spot_decal
            ? '#'.ltrim(ltrim($handover->micro_spot_decal, '#'), '0')
            : '—';
        $ward = $handover->donor?->ward?->name_en ?? $handover->safeHub?->ward?->name_en ?? '';

        return view('pages.handovers.protocol', [
            'handover' => $handover,
            'stages' => collect(self::STAGES)->map(fn ($s) => [
                'title' => $s[2],
                'copy' => $this->fill($s[3], $handover, $hub, $spot, $ward),
                'bn' => $this->fill($s[4], $handover, $hub, $spot, $ward),
            ]),
        ]);
    }
}
