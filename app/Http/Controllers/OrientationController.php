<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "হীবাতে আপনাকে স্বাগতম" — onboarding_dignity_orientation_flow_welcome_hiba.
 *
 * Three steps (মর্যাদা ও নীতি → পাড়া নির্বাচন → শপথ ও প্রবেশ). The screen is
 * public: a visitor may read it and, when signed in, pick the ward + safe hub
 * their handovers will default to.
 */
class OrientationController extends Controller
{
    public function index(Request $request): View
    {
        $step = (int) $request->query('step', 1);
        $step = min(3, max(1, $step));

        return view('pages.onboarding.index', [
            'step' => $step,
            'wards' => Ward::orderBy('name_en')->get(),
            'user' => $request->user(),
        ]);
    }

    public function saveWard(Request $request)
    {
        $validated = $request->validate([
            'ward_id' => ['required', 'exists:wards,id'],
            'pledge' => ['accepted'],
        ]);

        $request->user()->update(['ward_id' => $validated['ward_id']]);

        return redirect()
            ->route('onboarding.index', ['step' => 3])
            ->with('status', 'আপনার পাড়া ও ওয়ার্ড সংরক্ষণ করা হয়েছে। এখন সংহতি শপথ সম্পন্ন করুন।');
    }
}
