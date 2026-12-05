<?php

namespace Database\Seeders;

use App\Models\AdminSetting;
use App\Models\Location;
use Illuminate\Database\Seeder;

/**
 * ধাপ B — the four settings the location picker reads.
 *
 * They are seeded (not left to the fallbacks in code) so the steward opens
 * /admin/general-settings and sees the values the site is actually using, instead of
 * an empty select that silently means "Dhaka".
 */
class LocationSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $dhaka = Location::level('division')->orderBy('position')->value('id');

        $defaults = [
            'location.default_division' => $dhaka,
            'location.distance_unit' => 'km',
            'location.show_distance_public' => true,
            'location.detect_default' => 'auto',
        ];

        foreach ($defaults as $key => $value) {
            if (AdminSetting::get($key) === null) {
                AdminSetting::put($key, $value, 'LocationSeeder');
            }
        }

        $this->command?->info('location settings: default division #'.$dhaka.', km, public distance on, auto-detect on');
    }
}
