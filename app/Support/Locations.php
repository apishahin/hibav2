<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Location;
use App\Models\SafeHub;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * The one place that knows how a location tree is read: the cascade a form needs,
 * the chain a saved member has, and what a coordinate resolves to.
 *
 * Nothing here ever *saves* a guess. Auto-detect returns a suggestion; the caller
 * shows it in the form and the member confirms.
 */
class Locations
{
    /** Cache the whole active tree for the request — a form reads it several times. */
    protected static ?Collection $tree = null;

    public static function tree(): Collection
    {
        return self::$tree ??= Location::query()
            ->active()
            ->orderBy('position')
            ->orderBy('name_en')
            ->get();
    }

    public static function forget(): void
    {
        self::$tree = null;
    }

    /** Children of a node (null = the divisions), optionally filtered by level. */
    public static function children(?int $parentId, ?string $level = null): Collection
    {
        return self::tree()
            ->where('parent_id', $parentId)
            ->when($level, fn (Collection $c) => $c->where('level', $level))
            ->values();
    }

    /** The chain of ids for a member/listing, keyed by level — what the selects bind to. */
    public static function chainFor(?Location $node): array
    {
        return Location::chainFor($node);
    }

    /**
     * What a new form should start with: the member's saved location when there is
     * one, otherwise the steward's default division. Never a fabricated upazila.
     */
    public static function defaultChain(?User $user): array
    {
        if ($user?->location_id) {
            $node = $user->relationLoaded('location') ? $user->location : $user->location()->first();
            if ($node) {
                return self::chainFor($node);
            }
        }

        $defaultId = AdminSetting::remembered('location.default_division');
        $division = $defaultId
            ? self::tree()->firstWhere('id', (int) $defaultId)
            : self::tree()->firstWhere('level', 'division');

        return self::chainFor($division);
    }

    /**
     * A coordinate becomes an honest suggestion: the nearest node that actually has
     * coordinates, its full chain, the distance to it, and how good that number is.
     */
    public static function detect(float $lat, float $lng): array
    {
        // A '~' seeded district centre can be 10km from the member standing in the city
        // that gave it its name. So detection first tries a surveyed node, then any node
        // inside 2km, and only then falls back to the seeded nearest — whose distance
        // would be a guess dressed up as a measurement.
        $exact = Location::query()->active()->where('coords_quality', 'exact')
            ->whereNotNull('latitude')->whereNotNull('longitude')->get()
            ->sortBy(fn (Location $l) => Geo::haversineKm($lat, $lng, $l->latitude, $l->longitude))
            ->first();

        $near = Location::nearestWithCoordinates($lat, $lng, null, 2.0);

        $nearest = ($exact && Geo::haversineKm($lat, $lng, $exact->latitude, $exact->longitude) <= 25)
            ? $exact
            : ($near ?? Location::nearestWithCoordinates($lat, $lng));

        $hub = Geo::nearestHub($lat, $lng);
        $hubKm = $hub ? Geo::haversineKm($lat, $lng, $hub->latitude, $hub->longitude) : null;

        if (! $nearest) {
            return [
                'found' => false,
                'chain' => array_fill_keys(Location::LEVELS, null),
                'label' => null,
                'km' => null,
                'quality' => null,
                'hub' => $hub ? ['id' => $hub->id, 'name' => $hub->name_en, 'km' => round($hubKm, 2)] : null,
            ];
        }

        // In km when the node is surveyed or genuinely nearby; in metres when the member
        // is standing in it (a café 120m away is not "0.1 km").
        // Walk down from the matched node: among its children that have coordinates, the
        // one nearest to the member. That turns "Dhaka (division)" into "Dhaka district"
        // without pretending to know the union, and every step stays visible in the chip.
        $deepest = $nearest;
        $guard = 0;
        while ($guard++ < 4) {
            $children = Location::query()->active()
                ->where('parent_id', $deepest->id)
                ->whereNotNull('latitude')->whereNotNull('longitude')
                ->get()
                ->sortBy(fn (Location $c) => Geo::haversineKm($lat, $lng, $c->latitude, $c->longitude))
                ->first();

            if (! $children) {
                break;
            }

            $deepest = $children;
        }

        $chain = self::chainFor($deepest);

        $km = Geo::haversineKm($lat, $lng, $nearest->latitude, $nearest->longitude);
        $label = $km < 1
            ? number_format($km * 1000).' মি'
            : Geo::format($km);

        return [
            'found' => true,
            'location_id' => $deepest->id,
            'level' => $deepest->level,
            'matched_level' => $nearest->level,
            'chain' => $chain,
            'label' => $deepest->pathLabel(),
            'label_en' => $deepest->pathLabel('name_en'),
            'km' => round($km, 2),
            'km_label' => $label,
            'quality' => $nearest->coords_quality,
            'quality_label' => Geo::qualityLabel($nearest->coords_quality),
            'hub' => $hub ? [
                'id' => $hub->id,
                'name' => $hub->name_en,
                'name_bn' => $hub->name_bn,
                'km' => round($hubKm, 2),
                'km_label' => Geo::format($hubKm),
            ] : null,
        ];
    }

    /**
     * Layer 2 of the decision: a typed area name ("Dhanmondi", "ধানমন্ডি", "mirpur")
     * suggests matching nodes with their full path, so the member picks the tree node
     * instead of a free-text string nothing else can join on.
     */
    public static function suggest(string $term, int $limit = 8): array
    {
        $term = trim($term);

        if (mb_strlen($term) < 2) {
            return [];
        }

        return Location::query()
            ->active()
            ->search($term)
            ->orderByRaw("case when level = 'union' or level = 'pourashava' then 0 when level = 'upazila' then 1 when level = 'ward' then 2 else 3 end")
            ->limit($limit)
            ->get()
            ->map(fn (Location $l) => [
                'id' => $l->id,
                'level' => $l->level,
                'level_label' => $l->levelLabel(),
                'name_bn' => $l->name_bn,
                'name_en' => $l->name_en,
                'path' => $l->pathLabel(),
                'chain' => self::chainFor($l),
            ])
            ->all();
    }

    /**
     * The chain for a listing: its own location, else its giver's, else the default.
     * A listing is posted *by* someone who lives somewhere — that is the best answer.
     */
    public static function forListing($listing): array
    {
        if ($listing?->location_id) {
            return self::chainFor($listing->location);
        }

        $giver = $listing?->giver;

        if ($giver?->location_id) {
            return self::chainFor($giver->location);
        }

        return self::defaultChain(null);
    }

    /** The four (or five) selects, as [level => [level, label, parent_level]] for a blade. */
    public static function levelsForForm(): array
    {
        return [
            ['level' => 'division', 'parent' => null, 'label' => 'বিভাগ', 'en' => 'Division'],
            ['level' => 'district', 'parent' => 'division', 'label' => 'জেলা', 'en' => 'District'],
            ['level' => 'upazila', 'parent' => 'district', 'label' => 'উপজেলা', 'en' => 'Upazila'],
            // union and pourashava share a parent; the form shows one select whose options
            // carry their own level, so a member never has to know which one their area is.
            ['level' => 'local', 'parent' => 'upazila', 'label' => 'ইউনিয়ন / পৌরসভা', 'en' => 'Union / Pourashava'],
            ['level' => 'ward', 'parent' => 'local', 'label' => 'ওয়ার্ড', 'en' => 'Ward'],
        ];
    }

    /** Options for the "local" select: unions and pourashavas under an upazila. */
    public static function locals(?int $upazilaId): Collection
    {
        return self::tree()
            ->where('parent_id', $upazilaId)
            ->whereIn('level', ['union', 'pourashava'])
            ->values();
    }

    public static function nearestHubFor(?float $lat, ?float $lng): ?SafeHub
    {
        return $lat === null || $lng === null ? null : Geo::nearestHub($lat, $lng);
    }
}
