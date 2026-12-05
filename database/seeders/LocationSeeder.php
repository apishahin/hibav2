<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

/**
 * ধাপ B — ৮ বিভাগ + ৬৪ জেলা, with the district centres' coordinates.
 *
 * Coordinates are the district *centre*, not a surveyed boundary point, so every row
 * is seeded with coords_quality = 'approximate' and the admin tree prints a '~'.
 * Upazila / union / pourashava are left to the stewards — they know their own area.
 *
 * The seeder is idempotent: running it twice updates names, never duplicates.
 */
class LocationSeeder extends Seeder
{
    /** [division_en, division_bn, lat, lng, [[district_en, district_bn, lat, lng], ...]] */
    private const TREE = [
        ['Dhaka', 'ঢাকা', 23.8103, 90.4125, [
            ['Dhaka', 'ঢাকা', 23.8103, 90.4125],
            ['Gazipur', 'গাজীপুর', 23.9999, 90.4203],
            ['Kishoreganj', 'কিশোরগঞ্জ', 24.4449, 90.7766],
            ['Manikganj', 'মানিকগঞ্জ', 23.8617, 90.0003],
            ['Munshiganj', 'মুন্সিগঞ্জ', 23.5422, 90.5305],
            ['Narayanganj', 'নারায়ণগঞ্জ', 23.6238, 90.4992],
            ['Narsingdi', 'নরসিংদী', 23.9322, 90.7151],
            ['Tangail', 'টাঙ্গাইল', 24.2513, 89.9167],
            ['Faridpur', 'ফরিদপুর', 23.6070, 89.8429],
            ['Gopalganj', 'গোপালগঞ্জ', 23.0051, 89.8266],
            ['Madaripur', 'মাদারীপুর', 23.1641, 90.1897],
            ['Rajbari', 'রাজবাড়ী', 23.7574, 89.6445],
            ['Shariatpur', 'শরীয়তপুর', 23.2423, 90.4348],
        ]],

        ['Chattogram', 'চট্টগ্রাম', 22.3569, 91.7832, [
            ['Chattogram', 'চট্টগ্রাম', 22.3569, 91.7832],
            ['Cox\'s Bazar', 'কক্সবাজার', 21.4272, 92.0058],
            ['Cumilla', 'কুমিল্লা', 23.4607, 91.1809],
            ['Brahmanbaria', 'ব্রাহ্মণবাড়িয়া', 23.9571, 91.1115],
            ['Chandpur', 'চাঁদপুর', 23.2333, 90.6710],
            ['Feni', 'ফেনী', 23.0159, 91.3976],
            ['Lakshmipur', 'লক্ষ্মীপুর', 22.9447, 90.8282],
            ['Noakhali', 'নোয়াখালী', 22.8696, 91.0995],
            ['Rangamati', 'রাঙ্গামাটি', 22.6533, 92.1735],
            ['Khagrachhari', 'খাগড়াছড়ি', 23.1193, 91.9847],
            ['Bandarban', 'বান্দরবান', 22.1953, 92.2184],
        ]],

        ['Rajshahi', 'রাজশাহী', 24.3745, 88.6042, [
            ['Rajshahi', 'রাজশাহী', 24.3745, 88.6042],
            ['Bogura', 'বগুড়া', 24.8465, 89.3773],
            ['Pabna', 'পাবনা', 24.0064, 89.2372],
            ['Sirajganj', 'সিরাজগঞ্জ', 24.4534, 89.7007],
            ['Natore', 'নাটোর', 24.4206, 89.0003],
            ['Naogaon', 'নওগাঁ', 24.7936, 88.9318],
            ['Chapainawabganj', 'চাঁপাইনবাবগঞ্জ', 24.5965, 88.2775],
            ['Joypurhat', 'জয়পুরহাট', 25.0968, 89.0227],
        ]],

        ['Khulna', 'খুলনা', 22.8456, 89.5403, [
            ['Khulna', 'খুলনা', 22.8456, 89.5403],
            ['Jashore', 'যশোর', 23.1664, 89.2081],
            ['Satkhira', 'সাতক্ষীরা', 22.7185, 89.0705],
            ['Bagerhat', 'বাগেরহাট', 22.6516, 89.7859],
            ['Kushtia', 'কুষ্টিয়া', 23.9013, 89.1206],
            ['Jhenaidah', 'ঝিনাইদহ', 23.5449, 89.1539],
            ['Magura', 'মাগুরা', 23.4855, 89.4198],
            ['Meherpur', 'মেহেরপুর', 23.7622, 88.6318],
            ['Narail', 'নড়াইল', 23.1725, 89.5127],
            ['Chuadanga', 'চুয়াডাঙ্গা', 23.6402, 88.8418],
        ]],

        ['Barishal', 'বরিশাল', 22.7010, 90.3535, [
            ['Barishal', 'বরিশাল', 22.7010, 90.3535],
            ['Bhola', 'ভোলা', 22.6859, 90.6482],
            ['Pirojpur', 'পিরোজপুর', 22.5841, 89.9720],
            ['Patuakhali', 'পটুয়াখালী', 22.3596, 90.3299],
            ['Barguna', 'বরগুনা', 22.1596, 90.1267],
            ['Jhalokathi', 'ঝালকাঠি', 22.6406, 90.1987],
        ]],

        ['Sylhet', 'সিলেট', 24.8949, 91.8687, [
            ['Sylhet', 'সিলেট', 24.8949, 91.8687],
            ['Moulvibazar', 'মৌলভীবাজার', 24.4829, 91.7774],
            ['Habiganj', 'হবিগঞ্জ', 24.3745, 91.4155],
            ['Sunamganj', 'সুনামগঞ্জ', 25.0658, 91.3950],
        ]],

        ['Rangpur', 'রংপুর', 25.7439, 89.2752, [
            ['Rangpur', 'রংপুর', 25.7439, 89.2752],
            ['Dinajpur', 'দিনাজপুর', 25.6217, 88.6354],
            ['Nilphamari', 'নীলফামারী', 25.9317, 88.8560],
            ['Kurigram', 'কুড়িগ্রাম', 25.8072, 89.6295],
            ['Gaibandha', 'গাইবান্ধা', 25.3288, 89.5281],
            ['Lalmonirhat', 'লালমনিরহাট', 25.9923, 89.2847],
            ['Thakurgaon', 'ঠাকুরগাঁও', 26.0337, 88.4616],
            ['Panchagarh', 'পঞ্চগড়', 26.3411, 88.5542],
        ]],

        ['Mymensingh', 'ময়মনসিংহ', 24.7471, 90.4203, [
            ['Mymensingh', 'ময়মনসিংহ', 24.7471, 90.4203],
            ['Jamalpur', 'জামালপুর', 24.9375, 89.9372],
            ['Netrokona', 'নেত্রকোনা', 24.8103, 90.7279],
            ['Sherpur', 'শেরপুর', 25.0205, 90.0153],
        ]],
    ];

    public function run(): void
    {
        $divisionPosition = 0;

        foreach (self::TREE as [$divEn, $divBn, $divLat, $divLng, $districts]) {
            $division = Location::updateOrCreate(
                ['level' => 'division', 'name_en' => $divEn],
                [
                    'parent_id' => null,
                    'name_bn' => $divBn,
                    'latitude' => $divLat,
                    'longitude' => $divLng,
                    'coords_quality' => 'approximate',
                    'is_active' => true,
                    'position' => $divisionPosition++,
                ],
            );

            $districtPosition = 0;
            foreach ($districts as [$distEn, $distBn, $lat, $lng]) {
                Location::updateOrCreate(
                    ['level' => 'district', 'name_en' => $distEn, 'parent_id' => $division->id],
                    [
                        'name_bn' => $distBn,
                        'latitude' => $lat,
                        'longitude' => $lng,
                        'coords_quality' => 'approximate',
                        'is_active' => true,
                        'position' => $districtPosition++,
                    ],
                );
            }
        }

        $this->command?->info(
            'locations: '.Location::level('division')->count().' divisions, '
            .Location::level('district')->count().' districts'
        );
    }
}
