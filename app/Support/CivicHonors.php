<?php

namespace App\Support;

use App\Models\User;

/**
 * Computes the Civic Honors copy from real member activity.
 *
 * The design hardcodes its citation ("13 zero-waste gifts", "19.5 kg",
 * "421 community Duas"). Every figure here comes from the member's stored
 * counters so the certificate cannot overstate what somebody actually did.
 */
class CivicHonors
{
    /** Tier that unlocks the physical kit, per the "Gold Pillar" design. */
    public const REQUIRED_TIER = 'Gold';

    private ?User $member = null;

    /** Controller-friendly form: app(CivicHonors::class)->forMember($user). */
    public function forMember(User $member): static
    {
        $this->member = $member;

        return $this;
    }

    /** Direct construction used in tests and seeders. */
    public static function of(User $member): static
    {
        return (new static)->forMember($member);
    }

    /** True when the member has earned the physical certificate / mediator card. */
    public function isUnlocked(): bool
    {
        return in_array($this->member->civic_tier, ['Gold', 'Platinum'], true)
            || $this->member->gifts_given_count >= 25;
    }

    /** Headline badge above the sheet title. */
    public function milestoneLabel(): string
    {
        return $this->member->civic_tier === 'Platinum'
            ? 'Platinum Pillar Milestone'
            : 'Gold Pillar Milestone';
    }

    /** The three numbers the citation is built from. */
    public function figures(): array
    {
        return [
            'gifts' => (int) $this->member->gifts_given_count,
            // ধাপ G: the same figure the profile and the public page print — the weight of the
            // gifts on the ledger. The stored counter used to say 19.5 kg here and 12 kg there.
            'kg' => rtrim(rtrim(number_format(
                (float) $this->member->listings()->whereNotNull('published_at')->sum('item_weight_kg'), 1, '.', ''
            ), '0'), '.'),
            'duas' => (int) $this->member->duas_received_count,
        ];
    }

    /** "facilitating 13 zero-waste gifts, diverting 19.5 kg ... inspiring 28 Duas" */
    public function citation(): string
    {
        $f = $this->figures();
        $ward = $this->member->ward?->name_en ?? 'Dhaka';

        return sprintf(
            'In profound gratitude for unconditional neighborly stewardship—facilitating %s zero-waste gifts, diverting %s kg from landfills, and inspiring %s community Duas across %s.',
            $f['gifts'],
            $f['kg'],
            $f['duas'],
            $ward
        );
    }

    /** Name shown on the certificate, honouring the chosen language format. */
    public function displayName(string $format = 'both'): string
    {
        $en = $this->member->name;
        $bn = $this->member->name_bn;

        return match ($format) {
            'bn' => $bn ?: $en,
            'en' => $en,
            default => $bn ? "{$en} • {$bn}" : $en,
        };
    }

    /** Compact name for the ID card (English plus a short Bangla hint). */
    public function cardName(string $format = 'both'): string
    {
        $en = $this->member->name;
        $bn = $this->member->name_bn;

        return match ($format) {
            'bn' => $bn ?: $en,
            'en' => $en,
            default => $bn ? "{$en} • {$bn}" : $en,
        };
    }

    /** Short ward name for running text: "Dhanmondi Ward 15". */
    public function wardLabel(): string
    {
        return $this->member->ward?->name_en ?? 'Dhaka';
    }

    /** "Ward 15 Neighbor Trustee • Dhanmondi" */
    public function jurisdiction(): string
    {
        $ward = $this->member->ward?->name_en;
        $area = $this->member->area;

        return trim(($ward ? "{$ward} Neighbor Trustee" : 'Neighbor Trustee').($area ? " • {$area}" : ''));
    }

    /** True when the member holds a mediator licence (ID card is relevant). */
    public function isMediator(): bool
    {
        return (bool) $this->member->is_active_mediator;
    }

    /** Safe handover zones printed on the mediator card. */
    public function safeZones(): array
    {
        return $this->member->ward?->safeHubs?->pluck('name_bn')->filter()->take(3)->all()
            ?: ['Rabindra Sarobar Lake', 'Road 8/A Safe Kiosk', 'Satmasjid Community Hub'];
    }

    /**
     * The serial printed on the back of the physical pass,
     * in the design's shape: MED-DH15-2024-0842-REV
     */
    public function reverseSerial(): string
    {
        return 'MED-DH15-'.now()->year.'-'.str_pad((string) $this->member->id, 4, '0', STR_PAD_LEFT).'-REV';
    }
}
