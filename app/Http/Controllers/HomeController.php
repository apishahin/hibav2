<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GratitudeNote;
use App\Models\ImpactMetric;
use App\Models\Listing;
use App\Support\HomeLayout;
use App\Support\ImpactNumbers;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * ধাপ A4 — the home page is now composed, not hard-coded.
     *
     * Which sections appear, in what order, and what the hero says all come from
     * `HomeLayout` (backed by `admin_settings`, edited on /admin/homepage). This controller's
     * job is to fetch what those sections need and to drop any section whose content turns out
     * to be empty — an "empty stories" band with a heading and nothing under it is worse than
     * no band at all.
     */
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

        $stories = GratitudeNote::with('author')->public()->latest()->take(3)->get();

        // ধাপ A4: one source for the figures the home page and /impact both show.
        $numbers = ImpactNumbers::all();
        $hero = HomeLayout::hero();
        $campaign = HomeLayout::featuredCampaign();

        // The section list, minus anything with nothing to put in it. The hero is never dropped
        // (HomeLayout guarantees it); the rest earn their place.
        $sections = [];
        foreach (HomeLayout::sections() as $key => $meta) {
            if (! HomeLayout::enabled($key)) {
                continue;
            }

            $empty = match ($key) {
                'campaign' => $campaign === null,
                'stories' => $stories->isEmpty(),
                'grid' => $listings->isEmpty(),
                default => false,
            };

            if (! $empty) {
                $sections[$key] = $meta;
            }
        }

        return view('pages.home.index', [
            'sections' => $sections,
            'hero' => $hero,
            'heroPhoto' => $hero['photo'],
            'counters' => ImpactNumbers::counters(),
            'listings' => $listings,
            'categories' => Category::ordered()->get(),
            'counts' => ['stories' => $numbers['stories']] + Category::liveCounts(),
            'activeCategory' => $filters['category'],
            'metrics' => ImpactMetric::ordered()->get(),
            'featuredCampaign' => $campaign,
            'stories' => $stories,
            // The live figure, never the seeded marketing count. HomeLayout's counters use the
            // same number; this one stays because the feed header prints "N of M".
            'totalCount' => $numbers['live_gifts'],
            'showLoadMore' => $listings->count() >= 8,
            // The campaign strip is the one place a campaign's own copy is used; the rest of the
            // page must not pretend a campaign exists when none is featured.
            'campaignStripOn' => isset($sections['campaign']),
        ]);
    }
}
