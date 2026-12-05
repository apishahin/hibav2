<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Location;
use App\Models\SafeHub;
use Illuminate\Support\Collection;

/**
 * The safe hubs a form can offer, and the one it should start on.
 *
 * A hub belongs to an area — a steward creates it against a location node (upazila or
 * union), never against a free-text string. That is what lets the publish form pick the
 * nearest hub on its own: both the gift and the hub sit in the same tree, so the answer
 * is a walk up the parents, not a guess about a postcode.
 *
 * Two rules, in order:
 *   1. hubs that serve the chosen node (the node itself or any ancestor of it), nearest first;
 *   2. then every other active hub, farthest last and marked — so a member in a district
 *      with no hub yet still sees the real ones instead of an empty select.
 *
 * Nothing here decides for good: the form shows the nearest hub *selected* and the member
 * can change it. A suggested hub is never saved without passing through the form.
 */
class Hubs
{
    /** Public shape of a hub row: enough to render an option and nothing more. */
    public static function option(SafeHub $hub, ?float $km = null, ?string $why = null): array
    {
        return [
            'id' => $hub->id,
            'name' => $hub->name_en,
            'name_bn' => $hub->name_bn,
            'label' => $hub->name_bn.' — '.($hub->location?->name_bn ?? $hub->address),
            'node_id' => $hub->location_id,
            'lat' => $hub->latitude,
            'lng' => $hub->longitude,
            'spot' => $hub->micro_spots[0]['name'] ?? null,
            'km' => $km === null ? null : round($km, 2),
            'km_label' => $km === null ? null : Geo::format($km),
            'why' => $why,
        ];
    }

    /**
     * Hubs that serve a node: the node's own upazila/union first, then its parents'.
     * A hub attached to a union serves that union; one attached to the district serves
     * every union in it — which is exactly how a steward would describe it.
     */
    public static function forNode(?int $nodeId): Collection
    {
        $hubs = SafeHub::query()->active()->get();

        if (! $nodeId) {
            return $hubs;
        }

        $node = Locations::tree()->firstWhere('id', $nodeId);
        if (! $node) {
            return $hubs;
        }

        $chainIds = collect($node->ancestry())->pluck('id')->push($node->id)->all();

        return $hubs->filter(fn (SafeHub $h) => in_array((int) $h->location_id, $chainIds, true))->values();
    }

    /**
     * The picker's payload: the nearest hub first and marked as the suggestion, every other
     * active hub after it. `$lat/$lng` come from the cascade's own node or from auto-detect,
     * whichever the form has. Distance is measured from the hub's own coordinates — never
     * from a text address.
     */
    public static function payload(?int $nodeId = null, ?float $lat = null, ?float $lng = null, ?int $keepId = null): array
    {
        $hubs = SafeHub::query()->active()->get();

        // Where are we measuring from? The member's point if we have it, else the centre of
        // the node the cascade landed on (a union/upazila centre — approximate, and labelled so).
        $origin = null;
        $originWhy = 'node';
        if ($lat !== null && $lng !== null) {
            $origin = ['lat' => $lat, 'lng' => $lng];
            $originWhy = 'point';
        } elseif ($nodeId) {
            $node = Locations::tree()->firstWhere('id', $nodeId);
            if ($node?->hasCoordinates()) {
                $origin = ['lat' => (float) $node->latitude, 'lng' => (float) $node->longitude];
                $originWhy = 'node-centre';
            }
        }

        $chainIds = [];
        if ($nodeId) {
            $node = Locations::tree()->firstWhere('id', $nodeId);
            if ($node) {
                $chainIds = collect($node->ancestry())->pluck('id')->push($node->id)->all();
            }
        }

        $rows = $hubs->map(function (SafeHub $h) use ($origin) {
            $km = $origin && $h->latitude !== null && $h->longitude !== null
                ? Geo::haversineKm($origin['lat'], $origin['lng'], $h->latitude, $h->longitude)
                : null;

            // Does this hub sit in the chosen area (its own node or a parent of it)?
            $serves = $origin !== null;

            return ['hub' => $h, 'km' => $km, 'serves' => $serves];
        });

        // What the form will pre-select: the hub serving this node, nearest first. A hub the
        // member already saved wins, so editing a listing never silently moves its meet point.
        $serving = $rows->filter(fn ($r) => self::serves($r['hub']->location_id, $chainIds, $nodeId))
            ->sortBy(fn ($r) => $r['km'] ?? PHP_INT_MAX);

        $suggested = $keepId ? $hubs->firstWhere('id', (int) $keepId) : null;
        $suggested ??= $serving->first()['hub'] ?? null;

        $options = [];
        $seen = [];

        if ($suggested) {
            $km = $origin && $suggested->latitude !== null
                ? Geo::haversineKm($origin['lat'], $origin['lng'], $suggested->latitude, $suggested->longitude)
                : null;
            $inArea = self::serves($suggested->location_id, $chainIds, $nodeId);
            $options[] = self::option($suggested, $km, $inArea ? 'nearest' : 'saved');
            $seen[] = $suggested->id;
        }

        // Everything else that serves this area, then the rest of the country, so the select
        // is never empty and never pretends a far hub is close.
        $others = $rows
            ->reject(fn ($r) => in_array($r['hub']->id, $seen, true))
            ->sortBy(fn ($r) => [
                self::serves($r['hub']->location_id, $chainIds, $nodeId) ? 0 : 1,
                $r['km'] ?? PHP_INT_MAX,
            ]);

        foreach ($others as $r) {
            $inArea = self::serves($r['hub']->location_id, $chainIds, $nodeId);
            $options[] = self::option($r['hub'], $r['km'], $inArea ? 'area' : 'other');
            $seen[] = $r['hub']->id;
        }

        return [
            'options' => $options,
            'suggested' => $suggested?->id,
            // The area the list was ordered for, so the browser can repaint with the same
            // origin instead of starting from nothing.
            'node' => $nodeId,
            'origin' => $originWhy,
            'fallback' => (string) AdminSetting::remembered('location.hub_fallback', 'nearest'),
            'count' => count($options),
            // Honest wording for the line under the select: measured, or estimated from a
            // centre, or not comparable at all.
            'origin_label' => match ($originWhy) {
                'point' => 'আপনার অবস্থান থেকে',
                'node-centre' => 'এলাকার কেন্দ্র থেকে (আনুমানিক)',
                default => 'দূরত্ব অজানা',
            },
        ];
    }

    /**
     * Does a hub attached to `$hubNodeId` serve the area a member chose?
     *
     * Both directions count, because both are the truth:
     *   · the hub sits in the chosen area or one of its parents (a union hub serves its upazila);
     *   · the chosen area is a parent of the hub (a member who only chose "ঢাকা district"
     *     is still served by the Dhanmondi hub — it is inside their district).
     *
     * Nothing wider than that: a Mirpur hub is never "in your area" because both are in Dhaka.
     */
    public static function serves(?int $hubNodeId, array $chainIds, ?int $nodeId): bool
    {
        if (! $hubNodeId) {
            return false;
        }

        if (in_array((int) $hubNodeId, $chainIds, true)) {
            return true;                       // hub at, or above, the chosen node
        }

        if (! $nodeId) {
            return false;                      // nothing chosen yet: no claim either way
        }

        // Walking up from the hub: is the chosen node one of its ancestors?
        $tree = Locations::tree()->keyBy('id');
        $cur = $tree->get((int) $hubNodeId);
        $guard = 0;
        while ($cur && $guard++ < 8) {
            if ((int) $cur->parent_id === (int) $nodeId) {
                return true;
            }
            $cur = $cur->parent_id ? $tree->get((int) $cur->parent_id) : null;
        }

        return false;
    }

    /** Text for the chip under the select: why this hub is the one offered. */
    public static function whyLabel(array $option, ?string $unit = null): string
    {
        $km = $option['km'] ?? null;
        $distance = $km === null ? null : Geo::format($km, $unit);

        return match ($option['why'] ?? null) {
            'nearest' => $distance
                ? 'আপনার এলাকার নিকটতম হাব · '.$distance
                : 'আপনার এলাকার হাব',
            'saved' => 'আগে বেছে রাখা হাব',
            'area' => $distance ? 'আপনার এলাকার হাব · '.$distance : 'আপনার এলাকার হাব',
            default => $distance ? 'কাছের হাব · '.$distance.' (এলাকার বাইরে)' : 'এলাকার বাইরে',
        };
    }

    /**
     * Every active hub in one small array — the browser's copy.
     *
     * Only what an option needs: id, its area node, its coordinates, its printed label.
     * Six hubs is a few kilobytes; even a national list stays under a hundred.
     */
    public static function rows(): array
    {
        return SafeHub::query()->active()->with('location')->orderBy('name_en')->get()
            ->map(fn (SafeHub $h) => [
                'id' => $h->id,
                'node_id' => $h->location_id,
                'lat' => $h->latitude === null ? null : round((float) $h->latitude, 5),
                'lng' => $h->longitude === null ? null : round((float) $h->longitude, 5),
                'label' => $h->name_bn.' — '.($h->location?->name_bn ?? $h->address),
            ])->values()->all();
    }

    /** Nearest hub to a coordinate, ignoring the tree — used by handover scheduling. */
    public static function nearest(?float $lat, ?float $lng): ?SafeHub
    {
        if ($lat === null || $lng === null) {
            return null;
        }

        return SafeHub::query()->active()
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->get()
            ->sortBy(fn (SafeHub $h) => Geo::haversineKm($lat, $lng, $h->latitude, $h->longitude))
            ->first();
    }

    /** Which hubs sit under a node (their own or any child) — for the steward screen. */
    public static function countForNode(Location $node, Collection $hubs): int
    {
        $ids = collect($node->subtreeIds());

        return $hubs->filter(fn (SafeHub $h) => in_array((int) $h->location_id, $ids->all(), true))->count();
    }
}
