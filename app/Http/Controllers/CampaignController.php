<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Contracts\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        return view('pages.campaigns.index', [
            'campaigns' => Campaign::active()->latest()->paginate(9),
            'featured' => Campaign::active()->where('is_featured', true)->first(),
        ]);
    }

    public function show(Campaign $campaign): View
    {
        return view('pages.campaigns.show', ['campaign' => $campaign]);
    }
}
