<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'category' => $request->string('category', 'all')->toString(),
            'area' => $request->string('area', 'dhaka-all')->toString(),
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

        return view('pages.listings.show', [
            'listing' => $listing,
            'related' => Listing::with('giver')
                ->where('category', $listing->category)
                ->whereKeyNot($listing->id)
                ->take(4)
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.listings.create', [
            'categories' => Category::ordered()->where('slug', '!=', 'all')->get(),
            'hubs' => SafeHub::with('ward')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'category' => ['required', 'string'],
            'condition' => ['required', 'in:new,gently-used,functional'],
            'area' => ['required', 'string', 'max:80'],
            'handover_mode' => ['required', 'in:pickup,courier'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
        ]);

        $listing = Listing::create([
            'slug' => 'hb-'.random_int(100, 999).'-'.random_int(100, 999),
            'user_id' => $request->user()->id,
            'safe_hub_id' => $validated['safe_hub_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'condition' => str_replace('-', '_', $validated['condition']),
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'item_weight_kg' => 2.0,
            'area' => $validated['area'],
            'area_key' => strtolower(preg_replace('/[^a-z]/i', '', explode(' ', $validated['area'])[0])),
            'distance_km' => 1.0,
            'handover_mode' => $validated['handover_mode'],
            'badge_primary' => '100% FREE GIFT',
            'badge_secondary' => 'Newly Listed',
            'badge_secondary_tone' => 'primary',
            'published_at' => now(),
        ]);

        return redirect()
            ->route('listings.show', $listing)
            ->with('status', 'ধন্যবাদ! আপনার উপহারটি সম্প্রদায়ের জন্য প্রকাশিত হয়েছে।');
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
