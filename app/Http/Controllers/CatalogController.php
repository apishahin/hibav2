<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\Ward;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Search & Advanced Filter catalog
 * (design: uploads/code.html · archived as search_and_advanced_filter_catalog_hiba).
 *
 * The discovery feed stays as it was; this is the deep-filter surface behind it.
 * Every control here maps to a real query on the listings table — the counts in
 * the sidebar are computed from the same rows that the results show, so a filter
 * can never promise more than it returns.
 */
class CatalogController extends Controller
{
    /** Conditions offered in the sidebar. */
    public const CONDITIONS = [
        'like_new' => ['Like New / Mint', 'নতুনের মতো'],
        'gently_used' => ['Gently Used', 'যত্নে ব্যবহৃত'],
        'functional' => ['Needs TLC', 'সামান্য মেরামত প্রয়োজন'],
    ];

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'category' => $request->string('category', 'all')->toString(),
            'areas' => array_values(array_filter((array) $request->input('areas', []))),
            'hubs' => array_values(array_filter((array) $request->input('hubs', []))),
            'conditions' => array_values(array_filter((array) $request->input('conditions', []))),
            'max_distance' => $request->input('max_distance'),
            'ready_today' => $request->boolean('ready_today'),
            'mediator' => $request->boolean('mediator'),
            'safe_weather' => $request->boolean('safe_weather'),
            'urgent' => $request->boolean('urgent'),
            'sort' => $request->string('sort', 'newest')->toString(),
            'status' => $request->string('status', 'available')->toString(),
        ];

        $query = Listing::with(['giver', 'safeHub'])->filtered($filters);

        // The catalog is about what a neighbour can claim now, so that is the
        // default; the "everything" chip lifts the status filter.
        $listings = $query->paginate(6)->withQueryString();

        $hubs = SafeHub::with('ward')->orderByDesc('daylight_score')->get();
        $wards = Ward::orderBy('name_en')->get();

        // The filter has to speak the same language as the column: listings
        // store an area_key ("dhanmondi"), not a ward id.
        $areas = $this->areaOptions($wards);

        return view('pages.listings.catalog', [
            'listings' => $listings,
            'categories' => Category::ordered()->get(),
            'hubs' => $hubs,
            'wards' => $wards,
            'areas' => $areas,
            'conditions' => self::CONDITIONS,
            'filters' => $filters,
            'activeChips' => $this->activeChips($filters, $hubs, $areas, $categories = Category::ordered()->get()),
            'counts' => $this->counts(),
            'scopeLabel' => $this->scopeLabel($filters, $areas, $categories = Category::ordered()->get()),
            'telemetry' => $this->telemetry($listings, $hubs),
        ]);
    }

    /**
     * The removable chips above the results — each one knows the query key that
     * removes it, so "clear all" and per-chip removal are the same operation.
     */
    private function activeChips(array $filters, $hubs, $areas, $categories): array
    {
        $chips = [];

        if ($filters['search'] !== '') {
            $chips[] = ['label' => 'Search: '.$filters['search'], 'key' => 'search'];
        }

        if ($filters['category'] !== 'all') {
            $cat = $categories->firstWhere('slug', $filters['category']);
            if ($cat) {
                $chips[] = ['label' => 'Category: '.$cat->label, 'key' => 'category'];
            }
        }

        foreach ($filters['areas'] as $area) {
            $name = $areas->firstWhere('key', $area)['label'] ?? ucfirst((string) $area);
            $chips[] = ['label' => 'Area: '.$name, 'key' => 'areas', 'value' => $area];
        }

        foreach ($filters['hubs'] as $hub) {
            $name = $hubs->firstWhere('id', $hub)?->name_en ?? 'Hub';
            $chips[] = ['label' => 'Hub: '.$name, 'key' => 'hubs', 'value' => $hub];
        }

        foreach ($filters['conditions'] as $condition) {
            $chips[] = ['label' => 'Condition: '.(self::CONDITIONS[$condition][0] ?? $condition), 'key' => 'conditions', 'value' => $condition];
        }

        if ($filters['max_distance']) {
            $chips[] = ['label' => 'Within '.$filters['max_distance'].' km', 'key' => 'max_distance'];
        }

        foreach ([
            'ready_today' => 'Ready today',
            'mediator' => 'Mediator assisted',
            'safe_weather' => 'CCTV + rain canopy',
            'urgent' => 'Urgent relief',
        ] as $key => $label) {
            if (! empty($filters[$key])) {
                $chips[] = ['label' => $label, 'key' => $key];
            }
        }

        return $chips;
    }

    /**
     * One option per area_key that the listings actually use, labelled with the
     * ward name when one matches, plus its available count.
     */
    private function areaOptions($wards)
    {
        return Listing::query()
            ->where('claim_status', 'available')
            ->selectRaw('area_key, count(*) as total')
            ->groupBy('area_key')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) use ($wards) {
                $ward = $wards->first(fn ($w) => \Illuminate\Support\Str::slug(\Illuminate\Support\Str::before($w->name_en, ' Ward')) === $row->area_key);

                return [
                    'key' => $row->area_key,
                    'label' => $ward?->name_en ?? \Illuminate\Support\Str::headline((string) $row->area_key),
                    'count' => (int) $row->total,
                ];
            });
    }

    /** The one-line scope under the results count. */
    private function scopeLabel(array $filters, $areas, $categories): string
    {
        $cat = $filters['category'] !== 'all'
            ? ($categories->firstWhere('slug', $filters['category'])?->label ?? 'All items')
            : 'All items';

        $where = count($filters['areas']) === 1
            ? ($areas->firstWhere('key', $filters['areas'][0])['label'] ?? 'this area')
            : (count($filters['areas']) > 1 ? count($filters['areas']).' areas' : 'All wards & zones');

        return $cat.' · '.$where;
    }

    /** Sidebar counts, computed from the rows this page can actually return. */
    private function counts(): array
    {
        $available = Listing::where('claim_status', 'available');

        return [
            'total' => (clone $available)->count(),
            'everything' => Listing::count(),
            'areas' => (clone $available)->selectRaw('area_key, count(*) as total')->groupBy('area_key')->pluck('total', 'area_key'),
            'hubs' => (clone $available)->selectRaw('safe_hub_id, count(*) as total')->groupBy('safe_hub_id')->pluck('total', 'safe_hub_id'),
            'conditions' => (clone $available)->selectRaw('`condition`, count(*) as total')->groupBy('condition')->pluck('total', 'condition'),
            'categories' => (clone $available)->selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category'),
            'urgent' => (clone $available)->where('is_urgent', true)->count(),
            'ready_today' => (clone $available)->where('ready_today', true)->count(),
            'mediator' => (clone $available)->where('mediator_assisted', true)->count(),
        ];
    }

    /** The live telemetry pill: real numbers, never the design's samples. */
    private function telemetry($listings, $hubs): array
    {
        return [
            'gifts' => $listings->total(),
            'hubs' => $hubs->count(),
            'free' => 0,
        ];
    }
}
