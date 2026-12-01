<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Request as GiftRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'handover_window' => ['nullable', 'string', 'max:80'],
        ]);

        if ($listing->user_id === $request->user()->id) {
            return back()->withErrors(['message' => 'আপনি নিজের উপহারের জন্য অনুরোধ করতে পারবেন না।']);
        }

        if (! $listing->isAvailable()) {
            return back()->withErrors(['message' => 'এই উপহারটি ইতিমধ্যে অন্য একজন প্রতিবেশী গ্রহণ করেছেন।']);
        }

        GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $request->user()->id],
            ['message' => $validated['message'], 'status' => 'pending']
        );

        return redirect()
            ->route('dashboard')
            ->with('status', 'ধন্যবাদ! আপনার অনুরোধটি সম্মানের সাথে প্রতিবেশীর কাছে পাঠানো হয়েছে।');
    }
}
