<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * v2 screen 51 — API অ্যাক্সেস ও টোকেন.
 *
 * The plain-text token is flashed to the session exactly once, right after it is
 * issued, and only its prefix is ever shown again. Nothing here invents usage:
 * an unheld token shows "Never", and an expired one is labelled expired.
 */
class ApiAccessController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $tokens = ApiToken::with('creator:id,name')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderByDesc('created_at')
            ->get();

        return view('pages.admin.api-access', [
            'tokens' => $tokens,
            'q' => $q,
            'abilities' => ApiToken::ABILITIES,
            'counts' => [
                'active' => $tokens->filter->isActive()->count(),
                'revoked' => $tokens->whereNotNull('revoked_at')->count(),
                'expired' => $tokens->filter(fn ($t) => $t->revoked_at === null && ! $t->isActive())->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'abilities' => ['required', 'array', 'min:1'],
            'abilities.*' => ['string', 'in:'.implode(',', array_keys(ApiToken::ABILITIES))],
            'expiry' => ['required', 'in:30,90,365,never'],
        ], [
            'abilities.required' => 'Pick at least one scope — a token with no scope can read nothing.',
            'name.min' => 'Give the token a name a human can recognise later (min 3 characters).',
        ]);

        $expiresAt = $data['expiry'] === 'never' ? null : now()->addDays((int) $data['expiry']);

        [$plain, $token] = ApiToken::issue(
            $data['name'],
            $data['abilities'],
            $request->user()->id,
            $expiresAt,
        );

        // Shown once. The next request cannot recover it — only the hash exists.
        return redirect()
            ->route('admin.api-access')
            ->with('status', "Token “{$token->name}” created. Copy it now — it will not be shown again.")
            ->with('new_token', $plain);
    }

    public function revoke(Request $request, ApiToken $token): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:200'],
        ], [
            'reason.required' => 'Say why this token is being revoked — it goes in the record.',
        ]);

        if ($token->revoked_at) {
            return back()->withErrors(['reason' => 'That token is already revoked.']);
        }

        $token->forceFill([
            'revoked_at' => now(),
            'revoked_reason' => $data['reason'],
        ])->save();

        return back()->with('status', "Token “{$token->name}” revoked. Requests using it now return 401.");
    }
}
