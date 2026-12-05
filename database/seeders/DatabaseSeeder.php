<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // After the demo rows: the seeded gratitude notes belong to real handovers, so the
        // stories screen is not claiming something the database cannot back up.
        $this->call([
            LocationSeeder::class,         // step B — 8 divisions + 64 districts
            MetroAreaSeeder::class,        // step B — Dhaka/Chattogram/Sylhet thanas the dataset lacks
            LocationSettingsSeeder::class, // step B — default division, unit, privacy toggles
            SafeHubSeeder::class,          // step B2 — hubs attached to real areas
            HibaSeeder::class,
        ]);

        $this->command?->call('hiba:link-demo-handovers');
        $this->command?->call('hiba:repair-demo-fixtures');
    }
}
