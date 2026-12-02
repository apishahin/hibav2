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
            'area' => ['required', 'string', 'max:80'],
            // v2 screen 47: the minimum length and number rule come from the
            // security screen, so the form and the policy cannot drift apart.
            'password' => AuthPolicy::passwordRules(),
        ], AuthPolicy::passwordMessages());

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'area' => $validated['area'],
            'password' => $validated['password'],
            'avatar_initial' => mb_substr($validated['name'], 0, 1),
            'role' => 'member',
            'phone_proxy_token' => 'proxy_'.bin2hex(random_bytes(6)),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'স্বাগতম! আপনার হীবা অ্যাকাউন্ট তৈরি হয়েছে।');
    }
}
