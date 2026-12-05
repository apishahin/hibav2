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
        $nearest = self::nearestNode($lat, $lng);
        $hub = Geo::nearestHub($lat, $lng);
        $hubKm = $hub ? Geo::haversineKm($lat, $lng, $hub->latitude, $hub->longitude) : null;

        $hubPayload = $hub ? [
            'id' => $hub->id,
            'name' => $hub->name_en,
            'name_bn' => $hub->name_bn,
            'km' => round($hubKm, 2),
            'km_label' => Geo::format($hubKm),
        ] : null;

        if (! $nearest) {
            return [
                'found' => false,
                'chain' => array_fill_keys(Location::LEVELS, null),
                'label' => null,
                'km' => null,
                'quality' => null,
                'hub' => $hubPayload,
            ];
        }

        $node = $nearest;

        $km = Geo::haversineKm($lat, $lng, $node->latitude, $node->longitude);
        $label = $km < 1 ? number_format($km * 1000).' মি' : Geo::format($km);

        return [
            'found' => true,
            'location_id' => $node->id,
            'level' => $node->level,
            'matched_level' => $nearest->level,
            'chain' => self::chainFor($node),
            'label' => $node->pathLabel(),
            'ancestry' => self::ancestryNames($node),
            'label_bn' => $node->name_bn,
            'label_en' => $node->pathLabel('name_en'),
            'km' => round($km, 2),
            'km_label' => $label,
            'quality' => $node->coords_quality,
            'quality_label' => Geo::qualityLabel($node->coords_quality, $node->level),
            'hub' => $hubPayload,
        ];
    }

    /**
     * The node to start from: a surveyed one first (a steward measured it), then anything
     * with coordinates at all. The seeded district centres are the last resort.
     */
    protected static function nearestNode(float $lat, float $lng): ?Location
    {
        $all = Location::query()->active()
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->get();

        // A steward's measured node always wins — the only node that is known, not seeded.
        $exact = $all->where('coords_quality', 'exact')
            ->map(fn (Location $l) => ['node' => $l, 'km' => Geo::haversineKm($lat, $lng, $l->latitude, $l->longitude)])
            ->sortBy('km')->first();

        if ($exact && $exact['km'] <= 25) {
            return $exact['node'];
        }

        // Then the nearest node of ANY level — usually the union whose centre is closest.
        // It is accepted only when the member is genuinely inside it (<= 3km); its ancestors
        // are then correct by construction, which is what makes a union selection safe.
        $near = $all
            ->map(fn (Location $l) => ['node' => $l, 'km' => Geo::haversineKm($lat, $lng, $l->latitude, $l->longitude)])
            ->sortBy('km')
            ->first();

        if ($near && $near['km'] <= 3.0) {
            return $near['node'];
        }

        // Otherwise the district: the level the dataset always has, and the honest answer
        // for a city address whose thanas the dataset does not carry.
        return $all->where('level', 'district')
            ->map(fn (Location $l) => ['node' => $l, 'km' => Geo::haversineKm($lat, $lng, $l->latitude, $l->longitude)])
            ->sortBy('km')->first()['node'] ?? null;
    }

    /**
     * A typed area ("Mirpur 10", "Dhanmondi 27") → the tree node it most likely means.
     *
     * This exists for the older rows that carry `area` text and no node — the demo fixtures
     * and anything published before step B. It is a *guess*, so it follows three rules that
     * keep a guess honest:
     *   · the deepest matching level wins (a union beats an upazila beats a district);
     *   · ties prefer a node inside Dhaka district, where the demo data lives;
     *   · no match stays null — a wrong node is worse than an empty one, and the caller
     *     prints "এলাকা দেওয়া হয়নি" instead of inventing a place.
     */
    public static function guessNodeFromText(string $area): ?Location
    {
        $needle = self::normaliseArea($area);

        if (mb_strlen($needle) < 4) {
            return null;
        }

        $depth = array_flip(Location::LEVELS);

        // A match must *start* the typed area and leave only a harmless tail behind:
        // "mirpur 10" → "mirpur" + "10" is fine; "banani dohs" → "bana" + "ni dohs" is not.
        $candidates = self::tree()->filter(function (Location $node) use ($needle) {
            foreach ([$node->name_bn, $node->name_en] as $name) {
                $norm = self::normaliseArea((string) $name);

                if (mb_strlen($norm) < 4 || ! str_starts_with($needle, $norm)) {
                    continue;
                }

                $tail = trim(mb_substr($needle, mb_strlen($norm)));

                if ($tail === '' || preg_match('/^[0-9]+[a-z]?\b/', $tail)
                    || preg_match('/^(sector|road|block|lane|gate|dohs|west|east|north|south)\b/', $tail)) {
                    return true;
                }
            }

            return false;
        });

        if ($candidates->isEmpty()) {
            return null;
        }

        // Longest name wins (the most specific reading of what was typed), then the deepest
        // level, then a node inside the steward's default division — which is where the app's
        // own membership actually is. Everything else is a guess, and a guess is not stored.
        $scored = $candidates->sortBy([
            fn (Location $a, Location $b) => mb_strlen($b->name_en) <=> mb_strlen($a->name_en),
            fn (Location $a, Location $b) => ($depth[$b->level] ?? 0) <=> ($depth[$a->level] ?? 0),
        ])->values();

        // Same name, several places ("Mirpur" is in Dhaka, Kushtia and Sylhet): the platform's
        // own default division decides, because that is where its membership actually is.
        // The default is stored as `location.default_division`; when it is unset, Dhaka.
        $best = $scored->first();
        $sameName = $scored->filter(fn (Location $n) => mb_strlen($n->name_en) === mb_strlen($best->name_en));

        if ($sameName->count() > 1) {
            // Tried in this order: the steward's default division, then Dhaka — the place the
            // platform's own members and fixtures are. A numeric tie-break would be a coin toss.
            // Dhaka *district*, not Dhaka division: a member who typed "Mirpur 10" lives in the
            // capital, and the district is the smallest place that can settle the guess.
            $divisions = array_filter([
                (int) (self::tree()->first(fn (Location $n) => $n->level === 'district' && $n->name_en === 'Dhaka')?->id ?? 0),
                (int) AdminSetting::remembered('location.default_division', 0),
            ]);

            foreach ($divisions as $divisionId) {
                $inside = $sameName->first(fn (Location $n) => collect($n->ancestry())
                    ->contains(fn ($a) => (int) $a->id === $divisionId));

                if ($inside) {
                    return $inside;
                }
            }
        }

        return $best;
    }

    /** "  Dhanmondi 8A " → "dhanmondi 8a": lowercase, single spaces, nothing else. */
    protected static function normaliseArea(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', mb_strtolower($text)) ?? '');
    }

    /** ['সুবিল','দেবিদ্বার','কুমিল্লা','চট্টগ্রাম'] — the picker prints this under the name. */
    public static function ancestryNames(?Location $node): array
    {
        return collect($node?->ancestry() ?? [])->pluck('name_bn')->filter()->values()->all();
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

        $rows = Location::query()
            ->active()
            ->search($term)
            // Precise first: a union beats an upazila beats a district beats a division.
            ->orderByRaw("case when level in ('union','pourashava') then 0 when level = 'upazila' then 1 when level = 'ward' then 2 when level = 'district' then 3 else 4 end")
            ->orderBy('name_bn')
            ->limit($limit * 4)
            ->get();

        // A union without coordinates is still a real place, but it is a place auto-detect can
        // never confirm. Keep it in the list and say so, rather than quietly hiding a village.
        return $rows
            ->take($limit)
            ->map(fn (Location $l) => [
                'id' => $l->id,
                'level' => $l->level,
                'level_label' => $l->levelLabel(),
                'name_bn' => $l->name_bn,
                'name_en' => $l->name_en,
                'path' => $l->pathLabel(),
                'ancestry' => self::ancestryNames($l),
                'chain' => self::chainFor($l),
                'has_coords' => $l->hasCoordinates(),
            ])
            ->values()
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
