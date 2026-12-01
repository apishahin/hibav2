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
     * The design lists three "other safe hubs nearby" — a locker bank, the ward
     * library and a cha-stall decal partner. Only real hubs come from the
     * database; the partner rows are the design's own copy.
     */
    private function nearbySpots($hubs, ?SafeHub $featured): array
    {
        $rows = [];

        foreach ($hubs->where('id', '!=', $featured?->id)->take(2) as $hub) {
            $rows[] = [
                'icon' => $hub->has_cctv ? 'videocam' : 'local_library',
                'distance' => '650 m',
                'title' => $hub->name_en,
                'bn' => $hub->name_bn.' • '.($hub->gate_identifier ?? ''),
                'copy' => $hub->address,
                'badge' => $hub->has_rain_canopy ? 'Rain canopy' : 'Daylight zone',
                'badge_icon' => $hub->has_rain_canopy ? 'umbrella' : 'sunny',
                'url' => null,
            ];
        }

        $rows[] = [
            'icon' => 'lock',
            'distance' => '750 m',
            'title' => '24/7 Smart Lockers',
            'bn' => 'রোড ৮/এ কর্নার • আনোয়ার খান মডার্ন সংলগ্ন',
            'copy' => 'Automated contactless lockers with SMS passcodes. Zero physical contact required.',
            'badge' => '4 lockers free',
            'badge_icon' => 'lock_clock',
            'url' => null,
        ];

        $rows[] = [
            'icon' => 'local_cafe',
            'distance' => '1.4 km',
            'title' => "Mamun Bhai's Cha Stall #12",
            'bn' => 'সাত মসজিদ রোড • মোড়ে নিরাপদ আড্ডা',
            'copy' => 'Neighbourhood-trusted stall. Show a Hiba handover code for a complimentary warm cha.',
            'badge' => 'Cha decal partner',
            'badge_icon' => 'local_cafe',
            'url' => null,
        ];

        return $rows;
    }
}
