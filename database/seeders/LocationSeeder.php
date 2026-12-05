<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * ধাপ B — the real Bangladesh tree: 8 divisions, 64 districts, 495 upazilas, 4540 unions.
 *
 * Source data lives in database/data/bd-locations.json (division → district → upazila →
 * union, with each row's coordinates) so a fresh clone can be re-seeded without the
 * network. Everything is inserted with coords_quality = 'approximate': these are the
 * published area centres, not a surveyed point, and the UI prints a '~' for that reason.
 *
 * Idempotent: an existing node is matched by (parent, level, name_en) and only its
 * names/coordinates are refreshed — running it twice never duplicates a union.
 *
 * Upazila / union names come from the public dataset; a steward can still rename,
 * re-order or disable any node in /admin/locations.
 */
class LocationSeeder extends Seeder
{
    /** ~5100 inserts, chunked so SQLite is happy and the seeder stays quick. */
    private const CHUNK = 400;

    public function run(): void
    {
        $path = database_path('data/bd-locations.json');

        if (! is_file($path)) {
            $this->command?->warn('bd-locations.json is missing — only the divisions were seeded.');

            return;
        }

        $tree = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

        $now = now();
        $position = 0;

        foreach ($tree as [$divEn, $divBn, $lat, $lng, $code, $districts]) {
            $division = $this->upsertNode(null, 'division', $divEn, $divBn, $lat, $lng, $code, $position++);

            $districtPosition = 0;
            foreach ($districts as [$distEn, $distBn, $dLat, $dLng, $dCode, $upazilas]) {
                $district = $this->upsertNode($division, 'district', $distEn, $distBn, $dLat, $dLng, $dCode, $districtPosition++);

                $upazilaPosition = 0;
                foreach ($upazilas as [$upEn, $upBn, $uLat, $uLng, $uCode, $unions]) {
                    $upazila = $this->upsertNode($district, 'upazila', $upEn, $upBn, $uLat, $uLng, $uCode, $upazilaPosition++);

                    $unionPosition = 0;
                    $rows = [];
                    foreach ($unions as [$unEn, $unBn, $nLat, $nLng, $nCode]) {
                        $rows[] = [
                            'parent_id' => $upazila->id,
                            'level' => 'union',
                            'name_en' => $unEn,
                            'name_bn' => $unBn,
                            'code' => $nCode,
                            'latitude' => $nLat,
                            'longitude' => $nLng,
                            'coords_quality' => 'approximate',
                            'is_active' => true,
                            'position' => $unionPosition++,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    $this->insertMissing($rows);
                }
            }
        }

        Location::query()->whereNull('name_bn')->update(['name_bn' => '']);

        $counts = collect(Location::LEVELS)->mapWithKeys(
            fn ($level) => [$level => Location::where('level', $level)->count()]
        );

        $this->command?->info(
            'locations: '.$counts['division'].' divisions, '.$counts['district'].' districts, '
            .$counts['upazila'].' upazilas, '.($counts['union'] + $counts['pourashava']).' unions'
        );
    }

    private function upsertNode(?Location $parent, string $level, string $nameEn, string $nameBn, $lat, $lng, ?string $code, int $position): Location
    {
        $node = Location::firstOrNew([
            'parent_id' => $parent?->id,
            'level' => $level,
            'name_en' => $nameEn,
        ]);

        $node->fill([
            'name_bn' => $nameBn,
            'code' => $node->code ?: $code,
            'latitude' => $lat,
            'longitude' => $lng,
            'coords_quality' => 'approximate',
            'is_active' => true,
            'position' => $node->position ?? $position,
        ])->save();

        return $node;
    }

    /** One query per chunk instead of one per union. */
    private function insertMissing(array $rows): void
    {
        if (! $rows) {
            return;
        }

        $existing = Location::query()
            ->where('parent_id', $rows[0]['parent_id'])
            ->where('level', 'union')
            ->pluck('name_en')
            ->flip();

        $fresh = array_values(array_filter($rows, fn (array $row) => ! $existing->has($row['name_en'])));

        foreach (array_chunk($fresh, self::CHUNK) as $chunk) {
            Location::insert($chunk);
        }
    }
}
