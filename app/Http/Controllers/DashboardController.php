<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('pages.dashboard.index', [
            'user' => $user,
            // the header strip used to claim "1,420 gifts circulating"; count them instead
            'civicPulse' => Listing::where('claim_status', 'available')->count(),
            'myListings' => $user->listings()->latest()->take(6)->get(),
            'myRequests' => $user->requests()->with('listing')->latest()->take(6)->get(),
        ]);
    }
}
