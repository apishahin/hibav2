<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\SafeHub;
use App\Models\Ward;
use Illuminate\Database\Seeder;

/**
 * The starting set of safe hubs — one per area the demo touches, each attached to a real
 * node of the location tree so "nearest hub" has something true to work with.
 *
 * These are public landmarks (a lake pavilion, a library corner, a community centre), not
 * private addresses: the same standard the hub editor enforces in the steward portal. Every
 * coordinate here is the landmark's own, marked `exact` in the portal because a human placed
 * it — unlike the area centres, which stay `approximate`.
 *
 * Re-running is safe: `updateOrCreate` keys on the English name.
 */
class SafeHubSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'area' => ['ধানমন্ডি', 'upazila'],
                'name_en' => 'Rabindra Sarobar Lake Pavilion',
                'name_bn' => 'রবীন্দ্র সরোবর লেক প্যাভিলিয়ন',
                'address' => 'Lake Road 27, Dhanmondi — the pavilion beside the lake, east gate side',
                'gate_identifier' => 'Gate 3',
                'latitude' => 23.7435,
                'longitude' => 90.3735,
                'daylight_score' => 98,
                'has_cctv' => true,
                'has_rain_canopy' => true,
                'spots' => [
                    ['id' => 1, 'name' => 'Table #1 Lake Walk', 'decal' => '#01'],
                    ['id' => 4, 'name' => 'Table #4 Rain Canopy', 'decal' => '#04'],
                    ['id' => 6, 'name' => 'Table #6 Gate 3 Bench', 'decal' => '#06'],
                ],
            ],
            [
                'area' => ['মিরপুর', 'upazila'],
                'name_en' => 'Mirpur Botanical Garden Gate',
                'name_bn' => 'মিরপুর বোটানিক্যাল গার্ডেন গেট',
                'address' => 'Mirpur 10 — main gate of the National Botanical Garden, beside the ticket counter',
                'gate_identifier' => 'Main Gate',
                'latitude' => 23.8096,
                'longitude' => 90.3636,
                'daylight_score' => 95,
                'has_cctv' => true,
                'has_rain_canopy' => true,
                'spots' => [
                    ['id' => 1, 'name' => 'Ticket counter bench', 'decal' => '#01'],
                    ['id' => 2, 'name' => 'Lake-side shed', 'decal' => '#02'],
                ],
            ],
            [
                'area' => ['গুলশান', 'upazila'],
                'name_en' => 'Gulshan Lake Park Walkway',
                'name_bn' => 'গুলশান লেক পার্ক ওয়াকওয়ে',
                'address' => 'Gulshan 1 — the public walkway at the lake park, north entrance',
                'gate_identifier' => 'North Entrance',
                'latitude' => 23.7805,
                'longitude' => 90.4160,
                'daylight_score' => 96,
                'has_cctv' => true,
                'has_rain_canopy' => false,
                'spots' => [
                    ['id' => 1, 'name' => 'Entrance bench', 'decal' => '#01'],
                ],
            ],
            [
                'area' => ['সাভার', 'upazila'],
                'name_en' => 'Savar Bus Stand Community Corner',
                'name_bn' => 'সাভার বাস স্ট্যান্ড কমিউনিটি কর্নার',
                'address' => 'Savar bus stand — the community notice corner under the shed',
                'gate_identifier' => 'Notice Corner',
                'latitude' => 23.8388,
                'longitude' => 90.2637,
                'daylight_score' => 92,
                'has_cctv' => true,
                'has_rain_canopy' => true,
                'spots' => [
                    ['id' => 1, 'name' => 'Corner bench', 'decal' => '#01'],
                ],
            ],
            [
                'area' => ['দেবিদ্বার', 'upazila'],
                'name_en' => 'Debidwar Pourashava Community Centre',
                'name_bn' => 'দেবিদ্বার পৌরসভা কমিউনিটি সেন্টার',
                'address' => 'Debidwar pourashava — the community centre beside the main road mosque',
                'gate_identifier' => 'Front Porch',
                'latitude' => 23.5797,
                'longitude' => 90.9981,
                'daylight_score' => 94,
                'has_cctv' => false,
                'has_rain_canopy' => true,
                'spots' => [
                    ['id' => 1, 'name' => 'Front porch bench', 'decal' => '#01'],
                ],
            ],
            [
                'area' => ['কুমিল্লা আদর্শ সদর', 'upazila'],
                'name_en' => 'Cumilla Town Hall Ground',
                'name_bn' => 'কুমিল্লা টাউন হল মাঠ',
                'address' => 'Cumilla sadar — the public ground in front of the town hall',
                'gate_identifier' => 'Main Field',
                'latitude' => 23.4607,
                'longitude' => 91.1809,
                'daylight_score' => 97,
                'has_cctv' => true,
                'has_rain_canopy' => false,
                'spots' => [
                    ['id' => 1, 'name' => 'Field entrance', 'decal' => '#01'],
                ],
            ],
        ];

        foreach ($rows as $row) {
            // A hub with no area cannot be found by "nearest", so an unresolved name is
            // skipped loudly rather than saved as a dangling row.
            [$nameBn, $level] = $row['area'];
            $node = Location::query()
                ->where('name_bn', $nameBn)
                ->where('level', $level)
                ->when($level === 'upazila', function ($q) {
                    // The metro thanas repeat the name across districts; prefer Dhaka's.
                    $q->orderByRaw("case when parent_id in (select id from locations where name_bn = 'ঢাকা' and level = 'district') then 0 else 1 end");
                })
                ->first();

            if (! $node) {
                $this->command?->warn('SafeHubSeeder: area not found — '.$nameBn);
                continue;
            }

            $ward = $node->level === 'upazila' && $node->parent?->name_bn === 'ঢাকা'
                ? Ward::where('name_en', 'like', '%'.($nameBn === 'ধানমন্ডি' ? 'Dhanmondi' : '%').'%')->first()
                : null;

            SafeHub::updateOrCreate(
                ['name_en' => $row['name_en']],
                [
                    'name_bn' => $row['name_bn'],
                    'location_id' => $node->id,
                    'ward_id' => $ward?->id ?? Ward::where('name_en', 'Dhanmondi Ward 15')->value('id'),
                    'address' => $row['address'],
                    'gate_identifier' => $row['gate_identifier'],
                    'latitude' => $row['latitude'],
                    'longitude' => $row['longitude'],
                    'daylight_score' => $row['daylight_score'],
                    'has_cctv' => $row['has_cctv'],
                    'has_rain_canopy' => $row['has_rain_canopy'],
                    'micro_spots' => $row['spots'],
                    'is_active' => true,
                ]
            );
        }
    }
}
