<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Support\MediaStore;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'category' => $request->string('category', 'all')->toString(),
            'area' => $request->string('area', 'dhaka-all')->toString(),
            // ধাপ B: a tree node, so "Dhaka" finds a gift in Mirpur. The old area_key
            // filter keeps working for links that still carry it.
            'location_id' => $request->integer('location_id') ?: null,
            'condition' => $request->string('condition', 'all')->toString(),
            'handover' => $request->string('handover', 'all')->toString(),
            'sort' => $request->has('sort') ? $request->string('sort')->toString() : 'curated',
            'search' => $request->string('search')->toString(),
        ];

        $listings = Listing::with('giver')
            ->filtered($filters)
            ->paginate(12)
            ->withQueryString();

        return view('pages.listings.index', [
            'listings' => $listings,
            'categories' => Category::ordered()->get(),
            'activeCategory' => $filters['category'],
            'totalCount' => Category::where('slug', 'all')->value('display_count') ?? 1240,
        ]);
    }

    public function show(Listing $listing): View
    {
        $listing->load(['giver', 'safeHub.ward']);

        // ধাপ B: the handover hub, in the tree, so the page can say where it is
        // ("ধানমন্ডি · ঢাকা · ঢাকা") instead of two levels of ward string.
        $listing->loadMissing('location', 'safeHub.location');

        return view('pages.listings.show', [
            'listing' => $listing,
            'distance' => \App\Support\Distance::toListing($listing),
            'related' => Listing::with('giver')
                ->where('category', $listing->category)
                ->whereKeyNot($listing->id)
                ->when($listing->location_id, fn ($q) => $q->orderByRaw(
                    'case when location_id = ? then 0 else 1 end', [$listing->location_id]
                ))
                ->take(4)
                ->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('pages.listings.create', [
            'categories' => Category::ordered()->where('slug', '!=', 'all')->get(),
            'hubs' => SafeHub::active()->with('location')->orderBy('name_en')->get(),
            // ধাপ B: the member's own location if they have one, else the steward's default
            'chain' => $chain = \App\Support\LocationPicker::chainFor(null, $request->user()),
            // ধাপ B2: the hub the form starts on — the nearest one serving that area. The
            // member sees it pre-selected and can change it; nothing is saved until submit.
            'hubPayload' => \App\Support\Hubs::payload(
                collect($chain)->filter()->last() ?: null,
                $request->user()?->latitude !== null ? (float) $request->user()->latitude : null,
                $request->user()?->longitude !== null ? (float) $request->user()->longitude : null,
            ),
            // the sidebar card used to print "1,420 Free Gifts Shared / 248 blankets this week"
            'pulse' => [
                'open' => \App\Models\Listing::where('claim_status', 'available')->count(),
                'givers' => \App\Models\Listing::distinct()->count('user_id'),
                'handed' => \App\Models\Handover::whereIn('status', ['verified', 'completed'])->count(),
            ],
        ]);
    }

    /**
     * ধাপ B — one place that turns a picked tree node into the columns the app reads.
     *
     * `area` / `area_key` stay populated so every existing screen, filter and card keeps
     * working, but they are now derived from the node instead of typed. With no node
     * chosen the member's saved area is the honest fallback — never a made-up one.
     */
    protected function locationPayload(array $validated, Request $request): array
    {
        $location = ! empty($validated['location_id'])
            ? \App\Models\Location::find($validated['location_id'])
            : null;

        $area = $location?->name_bn
            ?? ($validated['area'] ?? null)
            ?? $request->user()?->area
            ?? 'ঢাকা';

        return [
            'location_id' => $location?->id,
            'area' => $area,
            'area_key' => strtolower(preg_replace('/[^a-z]/i', '', explode(' ', (string) ($location?->name_en ?? $area))[0])),
            'latitude' => $location?->latitude ?? ($validated['latitude'] ?? null),
            'longitude' => $location?->longitude ?? ($validated['longitude'] ?? null),
        ];
    }

    /**
     * A rejected publish must come back to the form with the member's input intact —
     * not to a blank page, and not back to the form looking as if nothing happened.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw (new ValidationException($validator))->redirectTo(route('listings.create'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'category' => ['required', 'string'],
            'condition' => ['required', 'in:new,gently-used,functional'],
            // ধাপ B: the area is now a tree node. The old free-text `area` is still
            // accepted (and still filled from the node) so nothing that posts it breaks.
            'location_id' => ['nullable', 'exists:locations,id'],
            'area' => ['nullable', 'string', 'max:80'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'handover_mode' => ['required', 'in:pickup,courier'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
            // The consent checkbox is part of the design's publish gate; the server
            // checks it too, so a scripted POST cannot skip it.
            'consent' => ['accepted'],
            // v2 screens 19 + 49: photos are validated against the saved policy and
            // compressed before they ever reach the disk.
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => MediaStore::uploadRules(),
        ], MediaStore::uploadMessages(), MediaStore::uploadAttributes());

        $photos = [];
        $stored = [];                       // measured results, for an honest message
        foreach ((array) $request->file('photos', []) as $file) {
            if ($file && $file->isValid()) {
                $result = MediaStore::storeListingPhoto($file, 'card');
                $photos[] = $result['url'];
                $stored[] = $result;
            }
        }

        $listing = Listing::create([
            'slug' => 'hb-'.random_int(100, 999).'-'.random_int(100, 999),
            'user_id' => $request->user()->id,
            'safe_hub_id' => $validated['safe_hub_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'condition' => str_replace('-', '_', $validated['condition']),
            // A real upload replaces the placeholder; with no photo we keep the
            // design placeholder rather than storing an empty array.
            'photo_paths' => $photos ?: ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'item_weight_kg' => 2.0,
            ...$this->locationPayload($validated, $request),
            'distance_km' => 1.0,
            'handover_mode' => $validated['handover_mode'],
            'badge_primary' => '100% FREE GIFT',
            'badge_secondary' => 'Newly Listed',
            'badge_secondary_tone' => 'primary',
            'published_at' => now(),
        ]);

        $message = 'ধন্যবাদ! আপনার উপহারটি সম্প্রদায়ের জন্য প্রকাশিত হয়েছে।';

        if ($stored) {
            // Only claim what was measured — see MediaStore::summary().
            $message .= ' '.MediaStore::summary($stored);
        }

        return redirect()
            ->route('listings.show', $listing)
            ->with('status', $message);
    }

    /**
     * উপহার পরিচালনা ও সম্পাদনা — edit_manage_gift_listing_listings_id_edit_hiba.
     * Only the giver may open or save this screen.
     */
    public function edit(Request $request, Listing $listing): View
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        return view('pages.listings.edit', [
            'listing' => $listing->load(['safeHub', 'giver', 'location']),
            'chain' => \App\Support\LocationPicker::chainFor($listing, $request->user()),
            'hubs' => SafeHub::active()->with('location')->orderBy('name_en')->get(),
            'hubPayload' => \App\Support\Hubs::payload(
                $listing->location_id,
                $listing->latitude !== null ? (float) $listing->latitude : null,
                $listing->longitude !== null ? (float) $listing->longitude : null,
                $listing->safe_hub_id,
            ),
            'categories' => Category::ordered()->where('slug', '!=', 'all')->get(),
            'claims' => $listing->requests()->with('requester')->latest()->get(),
        ]);
    }

    public function update(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'category' => ['required', 'string'],
            'condition' => ['required', 'in:new,gently-used,functional'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'area' => ['nullable', 'string', 'max:80'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'handover_mode' => ['required', 'in:pickup,courier'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
            // v2 screens 19 + 49: photos are validated against the saved policy and
            // compressed before they ever reach the disk.
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => MediaStore::uploadRules(),
        ], MediaStore::uploadMessages(), MediaStore::uploadAttributes());

        $photos = [];
        $stored = [];                       // measured results, for an honest message
        foreach ((array) $request->file('photos', []) as $file) {
            if ($file && $file->isValid()) {
                $result = MediaStore::storeListingPhoto($file, 'card');
                $photos[] = $result['url'];
                $stored[] = $result;
            }
        }

        $payload = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'condition' => str_replace('-', '_', $validated['condition']),
            ...$this->locationPayload($validated, $request),
            'handover_mode' => $validated['handover_mode'],
            'safe_hub_id' => $validated['safe_hub_id'],
        ];

        // New photos are appended to the existing set (max 6 in total) so a member
        // adding one shot never loses the ones already on the listing.
        if ($photos) {
            $existing = array_values(array_filter((array) $listing->photo_paths));
            $payload['photo_paths'] = array_slice(array_merge($existing, $photos), -6);
        }

        $listing->update($payload);

        $message = 'উপহারের তথ্য সংরক্ষণ করা হয়েছে।';
        if ($stored) {
            $message .= ' '.MediaStore::summary($stored);
        }

        return redirect()
            ->route('listings.edit', $listing)
            ->with('status', $message);
    }

    /** সাময়িক স্থগিত (Pause) / পুনরায় প্রকাশ — the design's two-state toggle. */
    public function toggle(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $paused = $request->boolean('pause');
        $listing->update(['claim_status' => $paused ? 'paused' : 'available']);

        return back()->with('status', $paused
            ? 'উপহারটি সাময়িকভাবে স্থগিত করা হয়েছে — নতুন আবেদন আসবে না।'
            : 'উপহারটি আবার প্রকাশ করা হয়েছে।');
    }

    /** অফলাইনে হস্তান্তরিত (Mark Given) — closes the listing without a handover. */
    public function markGiven(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $listing->update(['claim_status' => 'completed']);

        return back()->with('status', 'উপহারটি হস্তান্তরিত হিসেবে চিহ্নিত করা হয়েছে। ধন্যবাদ!');
    }

    /**
     * "Say Thanks" — increments the public blessings counter on the listing
     * and the giver's received-dua tally.
     */
    public function thank(Listing $listing): RedirectResponse
    {
        $listing->increment('duas_count');
        $listing->giver->increment('duas_received_count');

        return back()->with('status', 'আপনার দোয়া ও ধন্যবাদ প্রতিবেশীর কাছে পৌঁছে দেওয়া হয়েছে।');
    }
}
