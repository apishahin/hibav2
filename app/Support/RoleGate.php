<?php

namespace App\Support;

use App\Models\Role;

/**
 * ধাপ A8 — the one question the whole panel asks: may this person open this screen?
 *
 * It is asked in exactly two places, and both are structural rather than a habit:
 *
 *   · `EnsureUserIsAdmin` (now `EnsurePanelAccess`) on the whole `/admin` group — a delegate who is
 *     not allowed an area gets a 403, not a hidden link;
 *   · the sidebar, so the panel does not advertise doors that do not open.
 *
 * A hidden link is not a permission. Every control on this screen was assumed to be reachable by
 * anyone who could log in; that assumption is what this class replaces.
 */
class RoleGate
{
    /** A super admin is not a list of ticks — it is the owner. Always true, even mid-deploy. */
    public static function isOwner(?\App\Models\User $user): bool
    {
        return $user !== null && $user->role === 'super_admin';
    }

    public static function allows(?\App\Models\User $user, ?string $area): bool
    {
        if (! $user) {
            return false;
        }

        if (self::isOwner($user)) {
            return true;
        }

        // The dashboard is the panel's front door: anyone who may stand in the panel may open it,
        // otherwise a role with three areas has no landing page and every link 403s.
        if ($area === 'dashboard') {
            return true;
        }

        // Before the roles table exists (a half-run migration, or an old database), fall back to
        // the behaviour the app shipped with: an admin could open everything, a steward nothing
        // of the settings. Never a 500, never a silent lockout.
        $role = self::role($user);

        if ($role === null) {
            return $user->role === 'admin';
        }

        if ($area === null) {
            return false;
        }

        // The second lock: an area that is not delegable is refused even if a row names it. A row
        // can be written by a seeder, a migration or a curious person with a SQL client — the gate
        // is the only thing that has to be right, so it does not take the row's word for it.
        if (! in_array($area, Permissions::DELEGABLE, true)) {
            return false;
        }

        return in_array($area, $role->areas(), true);
    }

    public static function role(?\App\Models\User $user): ?Role
    {
        if (! $user || ! $user->role) {
            return null;
        }

        static $memo = [];
        $key = $user->role;

        if (! array_key_exists($key, $memo)) {
            $memo[$key] = Role::query()->where('name', $key)->first();
        }

        return $memo[$key];
    }

    /** For a request: the area of the route being opened, then the answer. */
    public static function allowsRoute(?\App\Models\User $user, ?string $routeName): bool
    {
        return self::allows($user, Permissions::areaFor($routeName));
    }

    /** Everything this person may open — used by the sidebar and by the "your panel" summary. */
    public static function areasFor(?\App\Models\User $user): array
    {
        if (! $user) {
            return [];
        }

        if (self::isOwner($user)) {
            return array_keys(Permissions::AREAS);
        }

        $role = self::role($user);

        if ($role === null) {
            return $user->role === 'admin' ? array_keys(Permissions::AREAS) : [];
        }

        return $role->areas();
    }
}
