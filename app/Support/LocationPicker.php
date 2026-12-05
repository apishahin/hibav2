<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Location;
use Illuminate\Support\Collection;

/**
 * Everything a location picker needs, shaped for the blade component.
 *
 * The picker is one component used by four screens (new gift, edit gift, profile,
 * register), so the cascade behaves the same everywhere and there is one place to fix.
 */
class LocationPicker
{
    /** Serialised as one JSON blob: five selects × ~70 options as DOM nodes is 350 rows of markup. */
    public static function payload(): array
    {
        // Only the top three levels travel with the page (8 + 64 + 495 rows ≈ 45KB). The
        // 4,540 unions are fetched per parent when a member opens the panel — a form page
        // must not carry half a megabyte of names it will probably never show.
        $nodes = Locations::tree()
            ->whereIn('level', ['division', 'district', 'upazila', 'pourashava', 'ward'])
            ->map(fn (Location $l) => [
                'id' => $l->id,
                'p' => $l->parent_id,
                'l' => $l->level,
                'bn' => $l->name_bn,
                'en' => $l->name_en,
            ])->values()->all();

        return [
            'nodes' => $nodes,
            'defaults' => Locations::defaultChain(null),
            'detect' => (string) AdminSetting::remembered('location.detect_default', 'auto'),
            'unit' => (string) AdminSetting::remembered('location.distance_unit', 'km'),
            // level => Bangla label, printed next to each search result
            'dividers' => [
                'division' => 'বিভাগ',
                'district' => 'জেলা',
                'upazila' => 'উপজেলা',
                'union' => 'ইউনিয়ন',
                'pourashava' => 'পৌরসভা',
                'ward' => 'ওয়ার্ড',
            ],
        ];
    }

    /** What a node's row should say under its name: "ধানমন্ডি · ঢাকা · ঢাকা". */
    public static function subtitle(Location $node): string
    {
        return collect($node->ancestry())->skip(1)->pluck('name_bn')->filter()->implode(' · ');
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

        return Locations::defaultChain($user);
    }

    public static function nodesAt(?int $parentId, array $levels): Collection
    {
        return Locations::tree()
            ->where('parent_id', $parentId)
            ->whereIn('level', $levels)
            ->values();
    }
}
