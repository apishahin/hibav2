<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * "আপনার থেকে ২.৩ কিমি" — the one place that decides whether a distance may be shown,
 * and how.
 *
 * Rules (decision 5.2), enforced here rather than in each blade:
 *  - the viewer's own coordinate is the only origin; without one the distance is
 *    unknown, and "unknown" is printed as such — never 0 km;
 *  - guests see the area only (unless the steward turned public distance on *and*
 *    the browser sent a position, which a guest cannot have without a session);
 *  - a listing keeps its own coordinate; falling back to the giver's saved position is
 *    explicitly labelled as the giver's, not the item's.
 */
class Distance
{
    public static function unit(): string
    {
        return (string) AdminSetting::remembered('location.distance_unit', 'km');
    }

    public static function showPublic(): bool
    {
        return (bool) AdminSetting::remembered('location.show_distance_public', true);
    }

    /** The signed-in member's position, if they have one. Guests never do. */
    public static function viewer(?User $user = null): ?array
    {
        $user ??= Auth::user();

        if (! $user || $user->latitude === null || $user->longitude === null) {
            return null;
        }

        return ['lat' => (float) $user->latitude, 'lng' => (float) $user->longitude];
    }

    /**
     * Distance from the viewer to a listing, with the honest source of the coordinate.
     *
     * Returns null when it cannot be measured — the caller prints "দূরত্ব অজানা".
     */
    public static function toListing(Listing $listing, ?User $user = null): ?array
    {
        $viewer = self::viewer($user);
        if (! $viewer) {
            return null;
        }

        if ($listing->latitude !== null && $listing->longitude !== null) {
            $source = 'listing';
            $lat = (float) $listing->latitude;
            $lng = (float) $listing->longitude;
        } elseif ($listing->location && $listing->location->hasCoordinates()) {
            $source = 'area';   // the tree node's centre, not the item's exact spot
            $lat = (float) $listing->location->latitude;
            $lng = (float) $listing->location->longitude;
        } else {
            return null;
        }

        $km = Geo::haversineKm($viewer['lat'], $viewer['lng'], $lat, $lng);

        return [
            'km' => $km,
            'label' => Geo::format($km, self::unit()),
            'source' => $source,
            'approximate' => $source !== 'listing',
        ];
    }

    /** For a rendered blade: the label, or null when the viewer may not / cannot see one. */
    public static function labelFor(Listing $listing, bool $guest = false): ?string
    {
        if ($guest && ! self::showPublic()) {
            return null;
        }

        $measured = self::toListing($listing);

        return $measured['label'] ?? null;
    }
}
