<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * ধাপ A8 — the other end of "assign by link".
 *
 * The link does not create an account and does not hand out access to a stranger: it gives a role
 * to the person who is *signed in* when they open it. A guest is sent to sign in and brought back.
 *
 * It is used once — the token is cleared the moment it is spent — so a link that was forwarded,
 * screenshotted or left in a browser history cannot be replayed.
 */
class RoleClaimController extends Controller
{
    public function claim(Request $request, string $token): RedirectResponse
    {
        $role = Role::where('token', $token)->first();

        if (! $role) {
            return redirect()->route('home')->withErrors([
                'role' => 'এই লিংকটি আর কাজ করছে না — হয় ব্যবহার হয়ে গেছে, নয়তো সুপার অ্যাডমিন নতুন লিংক বানিয়েছেন।',
            ]);
        }

        if (! $request->user()) {
            // Remember where they were going, then sign in.
            $request->session()->put('url.intended', route('roles.claim', ['token' => $token]));

            return redirect()->route('login')->with('status', 'লিংকটি কাজ করবে — আগে সাইন ইন করুন।');
        }

        if ($role->name === 'super_admin' || $role->is_builtin && $role->name === 'super_admin') {
            return redirect()->route('home');
        }

        $user = $request->user();

        if ($user->role === 'super_admin') {
            return redirect()->route('home')->with('status', 'সুপার অ্যাডমিনের রোল লিংক দিয়ে বদলায় না।');
        }

        $user->forceFill(['role' => $role->name])->save();
        $role->forceFill(['token' => null])->save();

        return redirect()->route('admin.dashboard')->with('status', "আপনাকে “{$role->label_bn}” রোলে নেওয়া হয়েছে।");
    }
}
