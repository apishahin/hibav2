<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\GratitudeNote;
use App\Models\ImpactMetric;
use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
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
            ->take(8)
            ->get();

        // Hero snapshot re-uses the handover photograph from the original screen.
        $heroPhoto = 'eb491abf17c5.jpg';

        return view('pages.home.index', [
            'listings' => $listings,
            'categories' => Category::ordered()->get(),
            'activeCategory' => $filters['category'],
            'metrics' => ImpactMetric::ordered()->get(),
            'featuredCampaign' => Campaign::active()->where('is_featured', true)->first(),
            'stories' => GratitudeNote::with('author')->public()->latest()->take(3)->get(),
            'heroPhoto' => $heroPhoto,
            // Live figure first; the seeded category display_count is marketing copy
            // ("1,240 gifts ready") and is only a fallback for an empty dev database.
            'totalCount' => max(
                Listing::whereNotNull('published_at')->count(),
                (int) Category::where('slug', 'all')->value('display_count')
            ),
            'showLoadMore' => $listings->count() >= 8,
        ]);
    }
}
