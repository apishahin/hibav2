<?php

namespace App\Http\Controllers;

use App\Models\SafeHub;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * mediator_safe_handover_hub_map_dhanmondi
 *
 * The ward hub map: the verified hubs of a member's own ward, the mediators
 * who cover them, and the partner spots around the lake. Everything is read
 * from safe_hubs / users so the screen never claims a hub that does not exist.
 */
class HubMapController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $ward = $user->ward ?? Ward::first();

        $hubs = SafeHub::with('ward')
            ->when($ward, fn ($q) => $q->where('ward_id', $ward->id))
            ->orderByDesc('daylight_score')
            ->get();

        // The showcase hub is the design's Rabindra Sarobar card; pick the
        // highest daylight score rather than hardcoding an id.
        $featured = $hubs->first();

        $mediators = User::with('ward')
            ->where('is_active_mediator', true)
            ->when($ward, fn ($q) => $q->where('ward_id', $ward->id))
            ->orderByDesc('karma_points')
            ->take(4)
            ->get();

        return view('pages.hubs.map', [
            'ward' => $ward,
            'hubs' => $hubs,
            'featured' => $featured,
            'mediators' => $mediators,
            'nearby' => $this->nearbySpots($hubs, $featured),
            'featuredMediators' => $mediators->take(2),
        ]);
    }

    /**
     * "Other safe hubs nearby" — only rows that exist in safe_hubs. Distances are
     * not stored anywhere in the schema, so the row says so instead of inventing
     * a number like "650 m".
     */
    private function nearbySpots($hubs, ?SafeHub $featured): array
    {
        $rows = [];

        foreach ($hubs->where('id', '!=', $featured?->id)->take(2) as $hub) {
            $rows[] = [
                'id' => $hub->id,
                'icon' => $hub->has_cctv ? 'videocam' : 'local_library',
                'distance' => $hub->latitude && $hub->longitude ? null : 'দূরত্ব অজানা',
                'title' => $hub->name_en,
                'bn' => $hub->name_bn.' • '.($hub->gate_identifier ?? ''),
                'copy' => $hub->address,
                'badge' => $hub->has_rain_canopy ? 'Rain canopy' : 'Daylight zone',
                'badge_icon' => $hub->has_rain_canopy ? 'umbrella' : 'sunny',
                'url' => null,
            ];
        }

        // No locker bank, library or cha-stall partner exists in the data model, so
        // this list stays exactly as long as the safe_hubs table is. The view shows
        // an honest "no other hub" line when it is empty.
        return $rows;
    }
}
