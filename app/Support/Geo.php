<?php

namespace App\Support;

use App\Models\Location;
use App\Models\SafeHub;

/**
 * Distance between two neighbours, without an external service.
 *
 * A browser's geolocation is accurate to roughly half a kilometre on a phone and a
 * seeded district centre is accurate to nothing at all — so every caller here gets a
 * number *and* the honest label for it, never a number alone.
 */
class Geo
{
    /** Earth's mean radius in kilometres. */
    private const EARTH_KM = 6371.0088;

    public static function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * self::EARTH_KM * asin(min(1.0, sqrt($a)));
    }

    public static function between(?float $lat1, ?float $lng1, ?float $lat2, ?float $lng2): ?float
    {
        if ($lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null) {
            return null;
        }

        return self::haversineKm($lat1, $lng1, $lat2, $lng2);
    }

    /** Distance this viewer has to travel to a point, using their own saved position. */
    public static function fromViewer(array $viewer, ?float $lat, ?float $lng): ?float
    {
        return self::between($viewer['latitude'] ?? null, $viewer['longitude'] ?? null, $lat, $lng);
    }

    /**
     * "২.৩ কিমি" in Bangla or "2.3 km" in English, in the unit the steward chose.
     * Null stays null: "অজানা" is printed by the caller, never a guessed "0 km".
     */
    public static function format(?float $km, ?string $unit = null): ?string
    {
        if ($km === null) {
            return null;
        }

        $unit = $unit ?: (string) \App\Models\AdminSetting::remembered('location.distance_unit', 'km');
        $miles = $unit === 'mi';

        $value = $miles ? $km * 0.621371 : $km;
        $suffix = $miles ? 'mi' : 'km';

        // One decimal everywhere a human reads it: "0.3 km" not "0.30 km", and the same
        // shape on the chip, the card and the plan screen.
        return number_format($value, 1).' '.$suffix;
    }

    /**
     * Human label for a stored coordinate: measured, approximate, or none at all.
     * The parenthetical names the level, because "district centre" printed under a union's
     * name is a lie about what was actually matched.
     */
    public static function qualityLabel(?string $quality, ?string $level = null): string
    {
        return match ($quality) {
            'exact' => 'সঠিক স্থানাঙ্ক',
            'approximate' => 'আনুমানিক ('.match ($level) {
                'union', 'pourashava' => 'ইউনিয়নের কেন্দ্র',
                'upazila' => 'এলাকার কেন্দ্র',
                'ward' => 'ওয়ার্ডের কেন্দ্র',
                default => 'জেলা কেন্দ্র',
            }.' · জরিপ করা নয়)',
            default => 'স্থানাঙ্ক নেই',
        };
    }

    /**
     * Nearest safe hub to a point. Used by the handover plan screen ("হাব: ০.৮ কিমি")
     * and by the auto-detect fallback for a listing that names no hub.
     */
    public static function nearestHub(float $lat, float $lng): ?SafeHub
    {
        return SafeHub::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->sortBy(fn (SafeHub $h) => self::haversineKm($lat, $lng, $h->latitude, $h->longitude))
            ->first();
    }

    /**
     * Nearest node of each level to a coordinate, so the four dropdowns can be filled
     * at once. A union with no coordinates of its own is skipped in favour of its
     * upazila — the caller shows which level was actually matched.
     */
    public static function chainForPoints(float $lat, float $lng): array
    {
        $node = Location::nearestWithCoordinates($lat, $lng);

        if (! $node) {
            return ['location' => null, 'chain' => array_fill_keys(Location::LEVELS, null), 'km' => null];
        }

        return [
            'location' => $node,
            'chain' => Location::chainFor($node),
            'km' => self::haversineKm($lat, $lng, $node->latitude, $node->longitude),
            'quality' => $node->coords_quality,
        ];
    }
}
