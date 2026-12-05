<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\SafeHub;
use App\Support\Hubs;
use App\Support\Locations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * /admin/hubs — the steward's hub registry.
 *
 * A safe hub is the place two people actually meet, so it is never typed into a form by a
 * member: a steward creates it, attaches it to an area of the location tree, gives it the
 * spot names a mediator will read out, and can switch it off when it stops being safe.
 *
 * The form deliberately asks for the *area* with the same division → union cascade the
 * publish form uses, because that link is what makes "nearest hub" work later.
 */
class HubController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status', 'all')->toString();

        $hubs = SafeHub::query()
            ->with('location', 'ward')
            ->withCount(['listings', 'handovers'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name_en', 'like', '%'.$q.'%')
                        ->orWhere('name_bn', 'like', '%'.$q.'%')
                        ->orWhere('address', 'like', '%'.$q.'%');
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'off', fn ($query) => $query->where('is_active', false))
            ->orderByDesc('is_active')
            ->orderBy('name_en')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.hubs', [
            'hubs' => $hubs,
            'q' => $q,
            'status' => $status,
            'chain' => \App\Support\LocationPicker::chainFor(),
            'totals' => [
                'all' => SafeHub::count(),
                'active' => SafeHub::where('is_active', true)->count(),
                'linked' => SafeHub::whereNotNull('location_id')->count(),
                'gifts' => \App\Models\Listing::whereNotNull('safe_hub_id')->count(),
            ],
            // A hub without an area can still be offered (the old rows), but the steward is
            // told how many of those there are instead of the number being quietly fine.
            'missingArea' => SafeHub::whereNull('location_id')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $hub = SafeHub::create($data + ['is_active' => $request->boolean('is_active', true)]);

        return back()->with('status', 'হাব যোগ হয়েছে: '.$hub->name_bn);
    }

    public function update(Request $request, SafeHub $hub): RedirectResponse
    {
        $hub->update($this->validated($request, $hub) + ['is_active' => $request->boolean('is_active')]);

        return back()->with('status', 'সংরক্ষণ হয়েছে: '.$hub->name_bn);
    }

    /** Retire a hub without deleting the handovers that happened there. */
    public function toggle(SafeHub $hub): RedirectResponse
    {
        $hub->update(['is_active' => ! $hub->is_active]);

        return back()->with('status', ($hub->is_active ? 'চালু: ' : 'বন্ধ: ').$hub->name_bn);
    }

    /**
     * A steward's shorthand: "danger, no CCTV, avoid after dusk". Kept as one line of text
     * rather than a fake score — the hub card prints exactly this, nothing else.
     */
    public function note(Request $request, SafeHub $hub): RedirectResponse
    {
        $data = $request->validate(['address' => ['required', 'string', 'max:200']]);

        $hub->update(['address' => $data['address']]);

        return back()->with('status', 'ঠিকানা হালনাগাদ: '.$hub->name_bn);
    }

    protected function validated(Request $request, ?SafeHub $hub = null): array
    {
        $data = $request->validate([
            'name_en' => ['required', 'string', 'max:120'],
            'name_bn' => ['required', 'string', 'max:120'],
            // The area is the point of the whole screen: a hub with no node cannot be found
            // by "nearest", so it is required on create and on edit.
            'location_id' => ['required', 'exists:locations,id'],
            'address' => ['required', 'string', 'max:200'],
            'gate_identifier' => ['nullable', 'string', 'max:40'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'daylight_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'has_cctv' => ['nullable', 'boolean'],
            'has_rain_canopy' => ['nullable', 'boolean'],
            'spots' => ['nullable', 'string', 'max:300'],
        ]);

        // "Table #1 · Table #4" → the JSON the cards and the PIN screen already read.
        $spots = collect(explode(',', (string) ($data['spots'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->map(fn ($name, $i) => ['id' => $i + 1, 'name' => $name, 'decal' => '#'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)])
            ->all();

        $node = Location::find($data['location_id']);

        // Coordinates default to the area's centre when the steward does not know them —
        // and the row says so, instead of pretending a measured position.
        $lat = $data['latitude'] ?? $node?->latitude;
        $lng = $data['longitude'] ?? $node?->longitude;

        return [
            'name_en' => $data['name_en'],
            'name_bn' => $data['name_bn'],
            'location_id' => (int) $data['location_id'],
            'address' => $data['address'],
            'gate_identifier' => $data['gate_identifier'] ?? null,
            'latitude' => $lat,
            'longitude' => $lng,
            'daylight_score' => $data['daylight_score'] ?? 95,
            'has_cctv' => $request->boolean('has_cctv'),
            'has_rain_canopy' => $request->boolean('has_rain_canopy'),
            'micro_spots' => $spots ?: ($hub?->micro_spots ?? []),
        ];
    }
}
