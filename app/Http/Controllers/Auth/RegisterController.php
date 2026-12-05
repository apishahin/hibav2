<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AuthPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('pages.auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            // ধাপ B: the area is a tree node; the free-text field stays as an optional label.
            'location_id' => ['nullable', 'exists:locations,id'],
            'area' => ['nullable', 'string', 'max:80'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            // v2 screen 47: the minimum length and number rule come from the
            // security screen, so the form and the policy cannot drift apart.
            'password' => AuthPolicy::passwordRules(),
        ], AuthPolicy::passwordMessages());

        $node = ! empty($validated['location_id'])
            ? \App\Models\Location::find($validated['location_id'])
            : null;

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'location_id' => $node?->id,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            // The tree names the area when one was picked; a typed landmark still wins.
            'area' => $validated['area'] ?? $node?->name_bn ?? 'ঢাকা',
            'password' => $validated['password'],
            'avatar_initial' => mb_substr($validated['name'], 0, 1),
            'role' => 'member',
            'phone_proxy_token' => 'proxy_'.bin2hex(random_bytes(6)),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'স্বাগতম! আপনার হীবা অ্যাকাউন্ট তৈরি হয়েছে।');
    }
}
