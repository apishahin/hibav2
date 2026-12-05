<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Location;
use App\Models\User;

/**
 * Everything the location picker needs, shaped once for every screen that has an area:
 * the publish form, the edit form, the profile and sign-up.
 *
 * The picker is a four-step cascade a member walks left to right —
 * বিভাগ → জেলা → উপজেলা → ইউনিয়ন / পৌরসভা — with auto-detect as a shortcut that fills the
 * same four selects. All of it runs from one small JSON blob in the page: no round trip
 * between the steps, so every choice lands instantly (and still works offline).
 */
class LocationPicker
{
    /**
     * The whole tree, compact.
     *
     * Rows are arrays, not objects, and the union level carries the names it needs printed
     * and searched (label + search text), so a select can be filled with a single pass and
     * no lookups. That is what keeps 5,129 rows under ~250KB and the first paint instant.
     *
     * Shape: [id, parent_id, levelIndex, name_bn, name_en] — four fields and nothing derived.
     * The option label ("সুবিল — দেবিদ্বার") and the search text are built in the browser by
     * walking the parent ids that are already in the blob, which costs one pass instead of an
     * ancestor query per row (that shortcut was 2MB and two seconds of server time).
     */
    public static function payload(): array
    {
        $nodes = Locations::tree()->map(fn (Location $l) => [
            $l->id,
            $l->parent_id,
            array_search($l->level, Location::LEVELS, true),
            $l->name_bn,
            $l->name_en,
        ])->values()->all();

        // Centres for the coarse levels only: a handful of kilobytes, and enough for the
        // hub block to measure "how far is this hub from the area you just chose" without a
        // second request. A union centre is deliberately absent — see the note in Hubs.
        $centres = [];
        foreach (self::coarseNodes() as $node) {
            $centres[$node->id] = [round((float) $node->latitude, 4), round((float) $node->longitude, 4)];
        }

        return [
            'levels' => Location::LEVELS,
            'centres' => $centres,
            // The active hubs, once, so the hub block can re-score them without a request.
            'hubs' => Hubs::rows(),
            'nodes' => $nodes,
            'labels' => [
                'division' => 'বিভাগ',
                'district' => 'জেলা',
                'upazila' => 'উপজেলা',
                'union' => 'ইউনিয়ন',
                'pourashava' => 'পৌরসভা',
                'ward' => 'ওয়ার্ড',
            ],
            'detect' => (string) AdminSetting::remembered('location.detect_default', 'auto'),
            'unit' => (string) AdminSetting::remembered('location.distance_unit', 'km'),
        ];
    }

    /** The area a picker was rendered for, so the hub block starts on the right node. */
    public static function nodeFor(array $chain): ?int
    {
        return collect($chain)->filter()->last() ?: null;
    }

    /** Division, district and upazila centres — used for client-side distance only. */
    protected static function coarseNodes(): \Illuminate\Support\Collection
    {
        return Locations::tree()
            ->whereIn('level', ['division', 'district', 'upazila'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->values();
    }

    /** The saved chain for a form: a listing's node, else its giver's, else the default. */
    public static function chainFor($listing = null, $user = null): array
    {
        if ($listing?->location_id) {
            return Location::chainFor($listing->location);
        }

        if ($user?->location_id) {
            return Location::chainFor($user->location);
        }

        return Locations::defaultChain($user instanceof User ? $user : null);
    }

    /** What a node's row says under its name, when a screen needs it server-side. */
    public static function subtitle(Location $node): string
    {
        return collect($node->ancestry())->skip(1)->pluck('name_bn')->filter()->implode(' · ');
    }
}
