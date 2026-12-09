<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\Permissions;
use App\Support\RoleGate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * ধাপ A8 — the role screen, and the two ways a super admin hands a role out.
 *
 * What a super admin can do here:
 *
 *   · invent a role ("Content editor", "Hub coordinator") with its own name and its own list of
 *     areas — the checkbox list is the left menu, section by section, so nothing is abstract;
 *   · edit what an existing role may do (the four built-in roles included, except the owner);
 *   · give that role to a member **by email** — one person, immediately;
 *   · or produce a **link** that gives that role to whoever opens it, once, and expires. That is
 *     for the case where the person already exists but the super admin does not want to handle a
 *     password, or for a role that should be claimed rather than assigned.
 *
 * Three refusals are built in, and each of them is the difference between a permission screen and
 * a toy:
 *
 *   · a delegated admin cannot open this screen at all (`roles` is not in Permissions::DELEGABLE),
 *     because a role editor that can edit its own role is a role editor with no permissions;
 *   · `super_admin` cannot be granted by link, and the last owner cannot be demoted or deleted;
 *   · an assign-by-link token can be used once, is random, and can be revoked by regenerating it.
 */
class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Role::query()->orderByDesc('is_builtin')->orderBy('name')->get();

        $editing = $request->filled('edit') ? Role::find($request->integer('edit')) : null;

        // The people who hold a role the panel knows about, so the screen can show who is affected
        // by an edit before it is made.
        $holders = User::query()
            ->whereIn('role', $roles->pluck('name'))
            ->selectRaw('role, count(*) as n')
            ->groupBy('role')
            ->pluck('n', 'role');

        return view('pages.admin.roles', [
            'roles' => $roles,
            'editing' => $editing,
            'holders' => $holders,
            'groups' => Permissions::groupedGroups(),
            'delegable' => Permissions::DELEGABLE,
            'builtin' => Role::BUILTIN,
            'link' => session('role_link'),
            'recent' => User::query()
                ->whereIn('role', $roles->where('is_builtin', false)->pluck('name'))
                ->orderByDesc('updated_at')
                ->limit(8)
                ->get(['id', 'name', 'email', 'role', 'updated_at']),
            'members' => User::query()->orderBy('name')->limit(200)->get(['id', 'name', 'email', 'role']),
        ]);
    }

    /** Create or update a role's name, wording and permission list. */
    public function save(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:40', 'regex:/^[a-z][a-z0-9_]*$/'],
            'label_bn' => ['required', 'string', 'max:80'],
            'label_en' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:300'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(Permissions::DELEGABLE)],
        ], [
            'name.regex' => 'রোলের নাম ইংরেজি ছোট হাতের অক্ষর, সংখ্যা আর _ দিয়ে — যেমন content_editor।',
            'permissions.*.in' => 'রোল ও অনুমতি পর্দাটি কেবল সুপার অ্যাডমিনের — এটি অন্য রোলে দেওয়া যায় না।',
        ]);

        $role = ! empty($data['id']) ? Role::findOrFail($data['id']) : new Role();
        $isNew = ! $role->exists;

        if ($role->exists && $role->name === 'super_admin') {
            return back()->withErrors(['name' => 'সুপার অ্যাডমিনের অনুমতি বদলানো যায় না — এটি মালিকানা, তালিকা নয়।']);
        }

        // A built-in role keeps its name: users' rows already hold that string.
        if ($role->exists && $role->is_builtin && $role->name !== $data['name']) {
            return back()->withErrors(['name' => 'সিস্টেমের নিজের রোলের নাম বদলানো যায় না (নামটাই ব্যবহারকারীর সারিতে আছে)।']);
        }

        if ($isNew && Role::where('name', $data['name'])->exists()) {
            return back()->withErrors(['name' => 'এই নামে একটি রোল আগেই আছে।']);
        }

        $role->fill([
            'name' => $role->is_builtin ? $role->name : $data['name'],
            'label_bn' => $data['label_bn'],
            'label_en' => $data['label_en'],
            'description' => $data['description'] ?? null,
            // Cleaned against the real area list: a stale name in an old payload cannot smuggle
            // an area back in, and `roles` can never be ticked into a delegate.
            'permissions' => array_values(array_intersect($data['permissions'] ?? [], Permissions::DELEGABLE)),
        ])->save();

        return redirect()
            ->route('admin.roles', ['edit' => $role->getKey()])
            ->with('status', $isNew ? 'নতুন রোল তৈরি হয়েছে।' : 'রোলের অনুমতি সংরক্ষণ করা হয়েছে।');
    }

    /** Delete a role that is not built in and has nobody in it. */
    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_builtin) {
            return back()->withErrors(['role' => 'সিস্টেমের নিজের রোল মুছে ফেলা যায় না।']);
        }

        $held = User::where('role', $role->name)->count();
        if ($held > 0) {
            return back()->withErrors(['role' => "এই রোলে {$held} জন আছেন — আগে তাঁদের অন্য রোলে নিন, তারপর মুছুন।"]);
        }

        $role->delete();

        return redirect()->route('admin.roles')->with('status', 'রোলটি মুছে ফেলা হয়েছে।');
    }

    /** Give a role to one person, by email, right now. */
    public function assign(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], ['email.exists' => 'এই ইমেইলে কোনো অ্যাকাউন্ট নেই — আগে সদস্য হিসেবে যোগ করুন, অথবা নিচের লিংকটি পাঠান।']);

        if ($role->name === 'super_admin') {
            return back()->withErrors(['email' => 'সুপার অ্যাডমিন এই পর্দা থেকে দেওয়া যায় না।']);
        }

        $user = User::where('email', $data['email'])->firstOrFail();
        $user->forceFill(['role' => $role->name])->save();

        return back()->with('status', "{$user->name} ({$user->email}) এখন “{$role->label_bn}” রোলে।");
    }

    /** Take somebody out of this role, back to member. */
    public function revoke(User $user): RedirectResponse
    {
        if ($user->role === 'super_admin') {
            return back()->withErrors(['role' => 'সুপার অ্যাডমিনের রোল এখান থেকে বদলানো যায় না।']);
        }

        $was = $user->role;
        $user->forceFill(['role' => 'member'])->save();

        return back()->with('status', "{$user->name}-কে “{$was}” থেকে সরিয়ে সদস্য করা হয়েছে।");
    }

    /**
     * A link that gives this role to whoever opens it — once, and only after signing in.
     *
     * The token is random and stored on the role row; regenerating it invalidates the old link,
     * which is the only "revoke" a super admin should need. Opening the link does not create an
     * account: a person with no account is sent to sign in first, then back.
     */
    public function link(Role $role): RedirectResponse
    {
        if ($role->name === 'super_admin') {
            return back()->withErrors(['role' => 'সুপার অ্যাডমিনের জন্য লিংক তৈরি হয় না।']);
        }

        $token = Str::random(48);
        $role->forceFill(['token' => $token])->save();

        return back()->with('role_link', [
            'role' => $role->name,
            'label' => $role->label_bn,
            'url' => route('roles.claim', ['token' => $token]),
        ])->with('status', 'লিংক তৈরি হয়েছে — একবার খোলা যাবে, আর নতুন লিংক বানালে পুরোনোটি বাতিল।');
    }

    /** The screen's own "why can't I see this?" answer, shown to a delegated admin. */
    public function denied(Request $request): View
    {
        $user = $request->user();
        $role = RoleGate::role($user);

        return view('pages.admin.role-denied', [
            'user' => $user,
            'role' => $role,
            'areas' => RoleGate::areasFor($user),
            'wanted' => Permissions::areaFor($request->query('route')),
        ]);
    }
}
