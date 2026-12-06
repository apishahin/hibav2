<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use Illuminate\Contracts\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        // The page counts what needs a home right now, per category, so its "biggest need"
        // strip is a live reading rather than a designer's guess.
        $needsByCategory = Listing::query()
            ->whereIn('claim_status', ['available', 'requested'])
            ->where(fn ($q) => $q->whereNull('claim_deadline_at')->orWhere('claim_deadline_at', '>', now()))
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('pages.campaigns.index', [
            'campaigns' => Campaign::active()->latest()->paginate(9),
            'featured' => Campaign::active()->where('is_featured', true)->first(),
            'categories' => Category::orderBy('position')->get(),
            'needsByCategory' => $needsByCategory,
            'hubs' => SafeHub::where('is_active', true)->get(),
        ]);
    }

    public function show(Campaign $campaign): View
    {
        return view('pages.campaigns.show', [
            'campaign' => $campaign,
            // A drive's drop-off points are the hubs that really exist right now.
            'hubs' => SafeHub::where('is_active', true)->orderBy('name_en')->get(),
        ]);
    }
}
