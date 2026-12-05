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

        // ধাপ C — the demo gifts get a real public window, so nothing on screen says
        // "published forever" while the rest of the app expires gifts.
        $given = \App\Support\Handovers::backfillWindows();
        $this->command?->info("public window set on {$given} demo gift(s)");

        // ...and the older rows get their tree node, so "nearest hub" has an area to read.
        $nodes = \App\Support\Handovers::backfillNodes();
        $this->command?->info(sprintf(
            'location node linked: %d gift(s), %d member(s); no match: %d gift(s), %d member(s)',
            $nodes['listings'][0], $nodes['users'][0], $nodes['listings'][1], $nodes['users'][1]
        ));

        $this->command?->call('hiba:link-demo-handovers');
        $this->command?->call('hiba:repair-demo-fixtures');
    }
}
