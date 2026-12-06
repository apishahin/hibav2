<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Location;
use App\Models\User;
use App\Support\AreaAudit;
use App\Support\Locations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * /admin/locations — the steward owns the tree, so it is editable from the portal
 * instead of a seeder run on the server.
 *
 * Everything here is additive: a node can be disabled (is_active = false) but never
 * deleted while a listing or a member points at it, so disabling a district can never
 * orphan somebody's gift.
 */
class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $level = $request->string('level', 'division')->toString();
        if (! in_array($level, Location::LEVELS, true)) {
            $level = 'division';
        }

        $q = $request->string('q')->toString();

        $query = Location::query()->with('parent')->withCount(['children', 'listings', 'users']);

        if ($q !== '') {
            $query->search($q);
        } elseif ($level !== 'all') {
            // Without a search the screen shows one level at a time — the tree is too
            // big to print in full, and a steward is normally editing one tier.
            $query->where('level', $level);
        }

        $nodes = $query->orderBy('level')->orderBy('position')->orderBy('name_en')->paginate(50)->withQueryString();

        return view('pages.admin.locations', [
            'nodes' => $nodes,
            'level' => $level,
            'q' => $q,
            'counts' => collect(Location::LEVELS)->mapWithKeys(
                fn ($l) => [$l => Location::where('level', $l)->count()]
            )->all(),
            'totals' => [
                'all' => Location::count(),
                'active' => Location::where('is_active', true)->count(),
                'mapped' => Location::whereNotNull('latitude')->count(),
                'linked' => Listing::whereNotNull('location_id')->count() + User::whereNotNull('location_id')->count(),
            ],
            'parentOptions' => $this->parentOptions(),
            'levels' => Location::LEVELS,
            // ধাপ E: the rows that still carry free text and no node. Nothing is guessed for
            // them; a steward points each one at the right place from this screen.
            'unmappedUsers' => AreaAudit::unmappedUsers(),
            'unmappedListings' => AreaAudit::unmappedListings(),
            'unmappedCounts' => AreaAudit::counts(),
        ]);
    }

    /** ধাপ E: point one member or one gift at the node a steward picked. */
    public function assignArea(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kind' => ['required', 'in:user,listing'],
            'id' => ['required', 'integer', 'min:1'],
            'location_id' => ['required', 'integer', 'min:1'],
            'force' => ['nullable', 'boolean'],
        ]);

        [$ok, $message] = AreaAudit::assign(
            $data['kind'],
            (int) $data['id'],
            (int) $data['location_id'],
            (bool) ($data['force'] ?? false),
        );

        return back()->with($ok ? 'status' : 'error', $message);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $location = Location::create($data);
        Locations::forget();

        return back()->with('status', 'যোগ করা হয়েছে: '.$location->name_bn.' ('.$location->levelLabel().')');
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $this->validated($request, $location);

        // A node cannot become its own ancestor: the tree would loop and every walk
        // up its parents would hang. Reject before the database does it silently.
        if (! empty($data['parent_id']) && in_array((int) $data['parent_id'], $location->subtreeIds(), true)) {
            return back()->withErrors(['parent_id' => 'একটি এলাকা নিজের বা নিচের কোনো এলাকার অধীনে যেতে পারে না।']);
        }

        $location->update($data);
        Locations::forget();

        return back()->with('status', 'সংরক্ষণ করা হয়েছে: '.$location->name_bn);
    }

    /** Enable / disable — the only "delete" the tree offers. */
    public function toggle(Location $location): RedirectResponse
    {
        $location->update(['is_active' => ! $location->is_active]);
        Locations::forget();

        return back()->with(
            'status',
            ($location->is_active ? 'চালু করা হয়েছে: ' : 'বন্ধ করা হয়েছে: ').$location->name_bn
        );
    }

    public function move(Request $request, Location $location): RedirectResponse
    {
        $direction = $request->string('direction', 'up')->toString();
        $location->update(['position' => max(0, $location->position + ($direction === 'up' ? -1 : 1))]);
        Locations::forget();

        return back()->with('status', 'ক্রম বদলানো হয়েছে: '.$location->name_bn);
    }

    /** CSV of the whole tree — the same data a steward might want in a spreadsheet. */
    public function export(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $rows = Location::with('parent')->orderBy('level')->orderBy('name_en')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'level', 'name_en', 'name_bn', 'parent', 'code', 'latitude', 'longitude',
                'coords_quality', 'is_active', 'position', 'path']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->level,
                    $row->name_en,
                    $row->name_bn,
                    $row->parent?->name_en,
                    $row->code,
                    $row->latitude,
                    $row->longitude,
                    $row->coords_quality,
                    $row->is_active ? 'yes' : 'no',
                    $row->position,
                    $row->pathLabel('name_en'),
                ]);
            }
            fclose($out);
        }, 'hiba-locations-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }

    protected function validated(Request $request, ?Location $existing = null): array
    {
        $data = $request->validate([
            'level' => ['required', Rule::in(Location::LEVELS)],
            'parent_id' => ['nullable', 'exists:locations,id'],
            'name_en' => ['required', 'string', 'max:80'],
            'name_bn' => ['required', 'string', 'max:80'],
            'code' => ['nullable', 'string', 'max:32'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'coords_quality' => ['nullable', Rule::in(['exact', 'approximate'])],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['parent_id'] = $data['parent_id'] ?? null;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['position'] = $data['position'] ?? 0;
        $data['coords_quality'] = ($data['latitude'] ?? null) === null
            ? 'approximate'
            : ($data['coords_quality'] ?? 'exact');

        return $data;
    }

    /** Grouped options for the parent select, so indentation shows the tree. */
    protected function parentOptions(): array
    {
        $byId = Location::orderBy('position')->orderBy('name_en')->get()->keyBy('id');

        return $byId->map(function (Location $l) use ($byId) {
            $depth = 0;
            $node = $l;
            while ($node->parent_id && $depth < 6) {
                $node = $byId->get($node->parent_id);
                $depth++;
            }

            return [
                'id' => $l->id,
                'label' => str_repeat('— ', $depth).$l->name_bn.' ('.$l->levelLabel().')',
                'level' => $l->level,
            ];
        })->values()->all();
    }
}
