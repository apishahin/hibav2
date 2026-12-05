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
        $this->call([
            LocationSeeder::class,         // step B — 8 divisions + 64 districts
            LocationSettingsSeeder::class, // step B — default division, unit, privacy toggles
            HibaSeeder::class,
        ]);
    }
}
