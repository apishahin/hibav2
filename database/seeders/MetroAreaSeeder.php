<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

/**
 * ধাপ B — the metro thanas the public union dataset does not carry.
 *
 * The bd-geocode dataset lists rural unions; Dhaka and Chattogram city are divided into
 * thanas / city zones, not unions, so a member standing in Dhanmondi had nothing closer
 * than the district centre to be matched to and auto-detect stopped three levels early.
 *
 * These are the well-known thanas, entered as upazila-level nodes under their district,
 * each with its centre. Approximate by nature (a thana is a neighbourhood, not a point),
 * so coords_quality stays 'approximate' and the UI prints the same '~' it prints for
 * every other seeded centre.
 *
 * A steward can rename, move or disable any of these in /admin/locations.
 */
class MetroAreaSeeder extends Seeder
{
    /** district name => [[name_en, name_bn, lat, lng], ...] */
    private const AREAS = [
        'Dhaka' => [
            ['Dhanmondi', 'ধানমন্ডি', 23.7461, 90.3742],
            ['Mirpur', 'মিরপুর', 23.8069, 90.3687],
            ['Uttara', 'উত্তরা', 23.8759, 90.3795],
            ['Gulshan', 'গুলশান', 23.7937, 90.4141],
            ['Banani', 'বনানী', 23.7936, 90.4043],
            ['Mohammadpur', 'মোহাম্মদপুর', 23.7607, 90.3580],
            ['Tejgaon', 'তেজগাঁও', 23.7639, 90.3960],
            ['Motijheel', 'মতিঝিল', 23.7294, 90.4177],
            ['Paltan', 'পল্টন', 23.7330, 90.4130],
            ['Ramna', 'রমনা', 23.7370, 90.3970],
            ['Khilgaon', 'খিলগাঁও', 23.7500, 90.4300],
            ['Rampura', 'রামপুরা', 23.7674, 90.4199],
            ['Badda', 'বাড্ডা', 23.7806, 90.4268],
            ['Cantonment', 'ক্যান্টনমেন্ট', 23.8200, 90.4000],
            ['Savar', 'সাভার', 23.8388, 90.2637],
            ['Keraniganj', 'কেরাণীগঞ্জ', 23.6900, 90.3700],
        ],
        'Chattogram' => [
            ['Kotwali', 'কোতোয়ালী', 22.3350, 91.8380],
            ['Panchlaish', 'পাঁচলাইশ', 22.3627, 91.8319],
            ['Double Mooring', 'ডবলমুরিং', 22.3300, 91.8000],
            ['Pahartali', 'পাহাড়তলী', 22.3800, 91.7900],
            ['Halishahar', 'হালিশহর', 22.3200, 91.7800],
            ['Patenga', 'পতেঙ্গা', 22.2400, 91.7900],
        ],
        'Sylhet' => [
            ['Sylhet Sadar', 'সিলেট সদর', 24.8949, 91.8687],
            ['Zindabazar', 'জিন্দাবাজার', 24.8940, 91.8720],
            ['Ambarkhana', 'আম্বরখানা', 24.9050, 91.8700],
        ],
    ];

    public function run(): void
    {
        $created = 0;

        foreach (self::AREAS as $districtName => $areas) {
            $district = Location::where('level', 'district')->where('name_en', $districtName)->first();

            if (! $district) {
                continue;
            }

            $position = 1000;   // after the dataset's own upazilas
            foreach ($areas as [$en, $bn, $lat, $lng]) {
                $node = Location::firstOrNew([
                    'parent_id' => $district->id,
                    'level' => 'upazila',
                    'name_en' => $en,
                ]);

                $isNew = ! $node->exists;

                $node->fill([
                    'name_bn' => $bn,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'coords_quality' => 'approximate',
                    'is_active' => true,
                    'position' => $node->position ?? $position++,
                ])->save();

                $created += $isNew ? 1 : 0;
            }
        }

        $this->command?->info('metro thanas: '.$created.' added (Dhaka, Chattogram, Sylhet)');
    }
}
