<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Ward;

/**
 * ধাপ A4 — the numbers a visitor sees, from one place.
 *
 * The home page and /impact used to compute their own figures, and the home page's counters came
 * from a `display_count` column that was **marketing copy**, not a count ("1,240 gifts ready" on a
 * database holding eleven). Two screens disagreeing about the same fact is the thing this class
 * exists to prevent: there is one query set, and both pages read it.
 *
 * Nothing here is invented. Where the real answer is zero, it says zero — a platform that has
 * handed over three gifts should show three, not a number chosen to look busy.
 */
class ImpactNumbers
{
    /** Everything both screens need, computed once per request. */
    public static function all(): array
    {
        $all = Handover::count();
        $verified = Handover::whereIn('status', ['verified', 'completed'])->count();

        return [
            'completed' => $verified,
            'this_week' => Handover::whereIn('status', ['verified', 'completed'])
                ->where('verified_at', '>=', now()->subWeek())
                ->count(),
            'non_monetary' => 0,   // the platform charges nothing — true, not a placeholder
            'givers' => Listing::distinct()->count('user_id'),
            'districts' => Ward::query()->distinct()->count('division'),
            'districts_total' => 64,
            'integrity' => $all > 0 ? round($verified / $all * 100, 1) : 0,
            'waste_kg' => (float) Handover::whereIn('handovers.status', ['verified', 'completed'])
                ->join('listings', 'listings.id', '=', 'handovers.listing_id')
                ->sum('listings.item_weight_kg'),
            'last_verified' => Handover::whereNotNull('verified_at')->latest('verified_at')->value('verified_at')
                ? \Illuminate\Support\Carbon::parse(
                    Handover::whereNotNull('verified_at')->latest('verified_at')->value('verified_at')
                )->diffForHumans()
                : 'কোনো যাচাই এখনো হয়নি',
            'members' => User::count(),
            'hubs' => SafeHub::count(),
            // The three figures the home page's counter strip shows by default.
            'live_gifts' => Listing::whereNotNull('published_at')
                ->where('claim_status', 'available')
                ->count(),
            'stories' => GratitudeNote::where('is_public', true)->count(),
            'all_handovers' => $all,
        ];
    }

    /**
     * The counter strip, as the guest sees it.
     *
     * A "live" counter is read from the database every time. A "promo" counter is a number the
     * steward typed — a target, a campaign figure, something true of a bigger picture than this
     * database. Both are legitimate; what is not legitimate is showing them identically. So every
     * tile carries `live: true|false`, and the screen labels the difference in words
     * ("লাইভ" / "প্রচারমূলক") rather than hoping nobody checks.
     *
     * Order, on/off and the promo values all come from `admin_settings` (`home.*`), which is what
     * the steward edits on /admin/homepage. Damaged or empty settings fall back to the defaults
     * below, so a half-saved form can never blank the home page.
     */
    public static function counters(): array
    {
        $live = self::all();

        $tiles = [
            'gifts' => [
                'label_bn' => 'উপহার প্রস্তুত',
                'label_en' => 'Gifts ready',
                'live' => true,
                'value' => $live['live_gifts'],
                'note_bn' => 'এখনই তালিকায় খোলা',
                'note_en' => 'Open on the list right now',
            ],
            'given' => [
                'label_bn' => 'সম্পন্ন হস্তান্তর',
                'label_en' => 'Completed handovers',
                'live' => true,
                'value' => $live['completed'],
                'note_bn' => 'যাচাই হওয়া, সত্যিকারের',
                'note_en' => 'Verified, not planned',
            ],
            'neighbours' => [
                'label_bn' => 'হীবা প্রতিবেশী',
                'label_en' => 'Neighbours',
                'live' => true,
                'value' => $live['members'],
                'note_bn' => 'নিবন্ধিত সদস্য',
                'note_en' => 'Registered members',
            ],
            'hubs' => [
                'label_bn' => 'সেফ হাব',
                'label_en' => 'Safe hubs',
                'live' => true,
                'value' => $live['hubs'],
                'note_bn' => 'সক্রিয় মিলনস্থল',
                'note_en' => 'Active meeting points',
            ],
        ];

        $saved = AdminSetting::remembered('home.counters', null);
        $saved = is_string($saved) ? json_decode($saved, true) : $saved;

        if (! is_array($saved) || $saved === []) {
            // Default order: all four live tiles, gifts and handovers first. Each tile carries its
            // own key so the admin screen can point at the tile it is editing.
            $default = [];

            foreach ($tiles as $key => $tile) {
                $default[] = ['key' => $key] + $tile;
            }

            return $default;
        }

        // Walk the four known tiles, not the saved rows: a tile the steward has never touched stays
        // on, and a saved row only ever changes its own tile. That way a half-filled post can make a
        // tile promotional or switch it off, but it cannot make the strip disappear.
        $out = [];

        foreach ($tiles as $key => $tile) {
            $row = $saved[$key] ?? null;

            if (is_array($row)) {
                if (empty($row['on'])) {
                    continue;           // explicitly switched off
                }

                // A promo tile shows the steward's number; a live tile always shows the database's,
                // even if a promo number was typed earlier and left behind.
                if (($row['mode'] ?? 'live') === 'promo') {
                    $tile['live'] = false;
                    $tile['value'] = is_numeric($row['value'] ?? null) ? (int) $row['value'] : $tile['value'];

                    foreach (['label_bn', 'label_en', 'note_bn'] as $field) {
                        if (filled($row[$field] ?? null)) {
                            $tile[$field] = (string) $row[$field];
                        }
                    }
                }
            }

            $out[] = ['key' => $key] + $tile;
        }

        if ($out === []) {
            // Everything off is a legitimate configuration, but an empty strip is not: fall back to
            // the four live tiles rather than rendering a counter section with nothing in it.
            foreach ($tiles as $key => $tile) {
                $out[] = ['key' => $key] + $tile;
            }
        }

        return $out;
    }

    /** The four tiles a steward can configure, in their canonical order. */
    public static function counterDefinitions(): array
    {
        return ['gifts', 'given', 'neighbours', 'hubs'];
    }
}
