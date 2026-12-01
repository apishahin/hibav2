<?php

namespace App\Http\Controllers;

use App\Models\ImpactMetric;
use App\Models\Listing;
use Illuminate\Contracts\View\View;

class ImpactController extends Controller
{
    public function index(): View
    {
        return view('pages.impact.index', [
            'metrics' => ImpactMetric::ordered()->get(),
            'sharedCount' => Listing::where('claim_status', 'completed')->count(),
        ]);
    }
}
