<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('pages.dashboard.index', [
            'user' => $user,
            'myListings' => $user->listings()->latest()->take(6)->get(),
            'myRequests' => $user->requests()->with('listing')->latest()->take(6)->get(),
        ]);
    }
}
