<?php

namespace App\Http\Controllers;

use App\Models\AbuseReport;
use App\Models\Handover;
use App\Models\SafeHub;
use Illuminate\Contracts\View\View;

class SafetyController extends Controller
{
    public function index(): View
    {
        return view('pages.safety.index');
    }

    /**
     * "হীবা নাগরিক সুরক্ষা ও মর্যাদা কেন্দ্র" — safety_centre_safety_hiba.
     * The public safety centre: 24/7 civic monitoring, the 6-digit protocol,
     * the no-photography rule, the emergency/support lines, the safe-hub
     * directory and the member's own report tracker.
     */
    public function centre(): View
    {
        $myReports = auth()->check()
            ? AbuseReport::where('reporter_id', auth()->id())->latest()->limit(5)->get()
            : collect();

        $myHandovers = auth()->check()
            ? Handover::with('safeHub')
                ->where(fn ($q) => $q->where('donor_id', auth()->id())->orWhere('recipient_id', auth()->id()))
                ->whereIn('status', ['scheduled', 'pending'])
                ->latest()
                ->limit(3)
                ->get()
            : collect();

        return view('pages.safety.centre', [
            'hubs' => SafeHub::all(),
            'myReports' => $myReports,
            'myHandovers' => $myHandovers,
            'openCount' => AbuseReport::whereIn('status', ['open', 'reviewing'])->count(),
            'resolvedCount' => AbuseReport::where('status', 'resolved')->count(),
        ]);
    }
}
