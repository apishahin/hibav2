<?php

namespace App\Support;

use App\Models\Listing;
use App\Models\User;

/**
 * ধাপ E — who is still carrying free-text `area` with no tree node behind it.
 *
 * Nothing here guesses. A row is listed only when the text it holds matches no node
 * confidently; a steward then points it at the right node by hand (or the member does it
 * from their own profile). Until then the row keeps its text and shows "এলাকা যাচাই হয়নি".
 */
class AreaAudit
{
    /** Members whose saved area maps to no node, newest first. */
    public static function unmappedUsers(int $limit = 50)
    {
        return User::whereNull('location_id')
            ->whereNotNull('area')
            ->where('area', '!=', '')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /** Gifts whose area maps to no node. */
    public static function unmappedListings(int $limit = 50)
    {
        return Listing::whereNull('location_id')
            ->whereNotNull('area')
            ->where('area', '!=', '')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public static function counts(): array
    {
        return [
            'users' => User::whereNull('location_id')->whereNotNull('area')->where('area', '!=', '')->count(),
            'listings' => Listing::whereNull('location_id')->whereNotNull('area')->where('area', '!=', '')->count(),
        ];
    }

    /**
     * Point a row at a node. Refuses a node that is not a place a person can live in
     * (a division or district is a region, not an address) so the map stays meaningful.
     */
    public static function assign(string $kind, int $id, int $locationId, bool $force = false): array
    {
        $node = \App\Models\Location::find($locationId);

        if (! $node) {
            return [false, 'এই এলাকা খুঁজে পাওয়া যায়নি।'];
        }

        if (! $force && in_array($node->level, ['division', 'district'], true)) {
            return [false, 'বিভাগ বা জেলা পুরো অঞ্চল — ঠিকানা হিসেবে উপজেলা/ইউনিয়ন/থানা বাছুন।'];
        }

        $model = match ($kind) {
            'user' => User::find($id),
            'listing' => Listing::find($id),
            default => null,
        };

        if (! $model) {
            return [false, 'সারিটি আর নেই।'];
        }

        $model->forceFill([
            'location_id' => $node->id,
            // keep the printed text in step with the node a steward chose
            'area' => $node->name_en ?? $model->area,
        ])->save();

        Locations::forget();

        return [true, '“'.($node->name_bn ?: $node->name_en).'” — এলাকাটি মিলিয়ে দেওয়া হয়েছে।'];
    }
}
