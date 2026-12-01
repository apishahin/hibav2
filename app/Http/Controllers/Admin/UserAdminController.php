<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = $request->query('role', 'all');

        $users = User::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")))
            ->when($role !== 'all', fn ($query) => $query->where('role', $role))
            ->orderByDesc('karma_points')
            ->paginate(15)
            ->withQueryString();

        return view('pages.admin.users', [
            'users' => $users,
            'q' => $q,
            'role' => $role,
            'roles' => User::select('role')->distinct()->pluck('role')->filter()->values(),
            'totals' => [
                'all' => User::count(),
                'mediators' => User::where('is_active_mediator', true)->count(),
                'suspended' => User::where('trust_label', 'suspended')->count(),
            ],
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:member,mediator,steward,admin,super_admin'],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        $user->update(['role' => $data['role']]);

        return back()->with('status', "{$user->name} is now a {$data['role']}.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'You cannot suspend your own account.']);
        }

        $suspended = $user->trust_label === 'suspended';
        $user->update(['trust_label' => $suspended ? null : 'suspended']);

        return back()->with('status', $suspended
            ? "{$user->name} reinstated."
            : "{$user->name} suspended from the hub.");
    }
}
