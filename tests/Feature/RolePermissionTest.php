<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * ধাপ A8 — roles a super admin invents, and the gate that makes them mean something.
 *
 * The panel assumed one thing about every screen: whoever can log in can open it. These tests hold
 * the four promises that replace that assumption —
 *
 *   · a delegated role opens what it was given and gets 403 on the rest (not a hidden link, a 403);
 *   · the role screen itself can never be delegated, or a delegate could grant itself everything;
 *   · `super_admin` is an owner, not a list of ticks: it cannot be demoted, deleted or handed out;
 *   · the built-in roles keep exactly what they had before this step, so installing A8 takes
 *     nothing away from anyone.
 */
class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        $u = User::where('email', 'steward@hiba.org')->firstOrFail();
        $u->forceFill(['role' => 'super_admin'])->save();

        return $u->fresh();
    }

    private function admin(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    private function member(): User
    {
        return User::where('email', 'nusrat@hiba.org')->firstOrFail();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HibaSeeder::class);
        Cache::flush();

        // The four built-in roles are a data migration in the real app; seed them here so every
        // test starts from the panel a steward would actually see.
        foreach (Role::BUILTIN as $name => [$bn, $en, $desc]) {
            Role::query()->updateOrCreate(['name' => $name], [
                'label_bn' => $bn, 'label_en' => $en, 'description' => $desc,
                'permissions' => Role::builtinPermissions($name), 'is_builtin' => true,
            ]);
        }
    }

    private function customRole(array $areas, string $name = 'content_editor'): Role
    {
        return Role::create([
            'name' => $name,
            'label_bn' => 'কনটেন্ট সম্পাদক',
            'label_en' => 'Content editor',
            'permissions' => $areas,
            'is_builtin' => false,
        ]);
    }

    // ---------------------------------------------------------------- what a role may open

    /** @test */
    public function a_delegated_role_opens_exactly_the_areas_it_was_given(): void
    {
        $this->customRole(['homepage', 'announcements']);
        $this->member()->forceFill(['role' => 'content_editor'])->save();

        $this->actingAs($this->member()->fresh())->get(route('admin.homepage'))->assertOk();
        $this->actingAs($this->member()->fresh())->get(route('admin.announcements'))->assertOk();

        // …and everything else is closed with a 403, not merely absent from the menu.
        foreach (['admin.users', 'admin.branding', 'admin.roles', 'admin.listings'] as $route) {
            $this->actingAs($this->member()->fresh())->get(route($route))->assertForbidden();
        }
    }

    /** @test */
    public function the_dashboard_is_open_to_anyone_who_may_stand_in_the_panel(): void
    {
        $this->customRole(['announcements']);
        $this->member()->forceFill(['role' => 'content_editor'])->save();

        $this->actingAs($this->member()->fresh())->get(route('admin.dashboard'))->assertOk();
    }

    /** @test */
    public function a_member_with_no_panel_role_is_still_refused_at_the_door(): void
    {
        $this->actingAs($this->member())->get(route('admin.dashboard'))->assertForbidden();
    }

    /** @test */
    public function the_role_screen_can_never_be_delegated(): void
    {
        // Handing a delegate the role editor would be handing it every permission, so the area is
        // not in the delegable list and the controller drops it even if it arrives in a payload.
        $this->assertNotContains('roles', Permissions::DELEGABLE);

        // Even a hand-written row cannot smuggle it in: the gate refuses a non-delegable area
        // whatever the row says. (`areas()` reports what the row claims; the gate is the judge.)
        $this->customRole(['roles', 'users'], 'sneaky');
        $this->assertContains('roles', Role::where('name', 'sneaky')->first()->permissions);

        $this->member()->forceFill(['role' => 'sneaky'])->save();
        $this->actingAs($this->member()->fresh())->get(route('admin.roles'))->assertForbidden();
    }

    /** @test */
    public function a_super_admin_can_open_every_area_without_being_given_any(): void
    {
        $owner = $this->owner();
        Role::where('name', 'super_admin')->update(['permissions' => json_encode([])]);

        // An empty permission list on the owner role changes nothing — ownership is not a list.
        foreach (['admin.roles', 'admin.homepage', 'admin.users', 'admin.audits'] as $route) {
            $this->actingAs($owner)->get(route($route))->assertOk();
        }
    }

    // ---------------------------------------------------------------- building a role

    /** @test */
    public function a_super_admin_creates_a_role_from_the_panel_and_it_takes_effect_immediately(): void
    {
        $this->actingAs($this->owner())->post(route('admin.roles.save'), [
            'name' => 'hub_coordinator',
            'label_bn' => 'হাব সমন্বয়ক',
            'label_en' => 'Hub coordinator',
            'description' => 'হাব আর এলাকা দেখেন।',
            'permissions' => ['hubs', 'locations'],
        ])->assertRedirect();

        $role = Role::where('name', 'hub_coordinator')->firstOrFail();
        $this->assertSame(['hubs', 'locations'], $role->areas());
        $this->assertFalse($role->is_builtin);
    }

    /** @test */
    public function an_unknown_permission_is_dropped_rather_than_stored(): void
    {
        $this->actingAs($this->owner())->post(route('admin.roles.save'), [
            'name' => 'sloppy',
            'label_bn' => 'এলোমেলো',
            'label_en' => 'Sloppy',
            'permissions' => ['users', 'this_area_does_not_exist'],
        ])->assertSessionHasErrors('permissions.1');

        $this->assertSame(0, Role::where('name', 'sloppy')->count());
    }

    /** @test */
    public function a_role_name_must_look_like_a_role_name(): void
    {
        $this->actingAs($this->owner())->post(route('admin.roles.save'), [
            'name' => 'Content Editor!',
            'label_bn' => 'ক',
            'label_en' => 'C',
        ])->assertSessionHasErrors('name');
    }

    /** @test */
    public function a_role_that_still_has_people_in_it_cannot_be_deleted(): void
    {
        $role = $this->customRole(['users'], 'held_role');
        $this->member()->forceFill(['role' => 'held_role'])->save();

        $this->actingAs($this->owner())
            ->delete(route('admin.roles.destroy', $role))
            ->assertSessionHasErrors('role');

        $this->assertSame(1, Role::where('name', 'held_role')->count());
    }

    /** @test */
    public function a_builtin_role_cannot_be_deleted(): void
    {
        $admin = Role::where('name', 'admin')->firstOrFail();

        $this->actingAs($this->owner())
            ->delete(route('admin.roles.destroy', $admin))
            ->assertSessionHasErrors('role');

        $this->assertSame(1, Role::where('name', 'admin')->count());
    }

    // ---------------------------------------------------------------- handing it out

    /** @test */
    public function a_role_can_be_given_to_one_person_by_email(): void
    {
        $role = $this->customRole(['announcements'], 'announcer');

        $this->actingAs($this->owner())
            ->post(route('admin.roles.assign', $role), ['email' => 'nusrat@hiba.org'])
            ->assertRedirect();

        $this->assertSame('announcer', $this->member()->fresh()->role);
    }

    /** @test */
    public function a_role_link_gives_the_role_once_and_then_stops_working(): void
    {
        $role = $this->customRole(['stories'], 'story_editor');

        $this->actingAs($this->owner())->post(route('admin.roles.link', $role))->assertRedirect();
        $token = $role->fresh()->token;
        $this->assertNotEmpty($token);

        $this->actingAs($this->member())->get(route('roles.claim', ['token' => $token]))->assertRedirect(route('admin.dashboard'));
        $this->assertSame('story_editor', $this->member()->fresh()->role);
        $this->assertNull($role->fresh()->token, 'a link that was used is spent');

        // Opening the same link again does nothing at all.
        $this->actingAs($this->member())->get(route('roles.claim', ['token' => $token]))->assertRedirect(route('home'));
    }

    /** @test */
    public function a_guest_opening_a_role_link_is_asked_to_sign_in_first(): void
    {
        $role = $this->customRole(['stories'], 'story_editor');
        $role->forceFill(['token' => 'abcdefghijklmnopqrstuvwxyz0123456789'])->save();

        $this->get(route('roles.claim', ['token' => 'abcdefghijklmnopqrstuvwxyz0123456789']))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function the_owner_role_is_never_handed_out_by_link(): void
    {
        $role = Role::where('name', 'super_admin')->firstOrFail();

        $this->actingAs($this->owner())
            ->post(route('admin.roles.link', $role))
            ->assertSessionHasErrors('role');

        $this->assertNull($role->fresh()->token);
    }

    /** @test */
    public function nobody_can_demote_the_owner_from_this_screen(): void
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->post(route('admin.roles.revoke', $owner))
            ->assertSessionHasErrors('role');

        $this->assertSame('super_admin', $owner->fresh()->role);
    }

    // ---------------------------------------------------------------- the install itself

    /** @test */
    public function installing_this_step_took_nothing_away_from_the_two_builtin_panel_roles(): void
    {
        // An existing admin keeps every screen it could open before A8 except the new role editor;
        // a steward keeps the moderation and content screens it always had.
        $admin = Role::where('name', 'admin')->firstOrFail()->areas();
        $steward = Role::where('name', 'steward')->firstOrFail()->areas();

        foreach (['homepage', 'donation', 'announcements', 'branding', 'settings', 'users'] as $area) {
            $this->assertContains($area, $admin, "admin lost {$area}");
        }

        $this->assertNotContains('roles', $admin, 'the role editor belongs to the owner');

        foreach (['moderation', 'abuse', 'users', 'campaigns'] as $area) {
            $this->assertContains($area, $steward, "steward lost {$area}");
        }

        $this->assertNotContains('homepage', $steward, 'a steward was never a settings editor');
    }

    /** @test */
    public function every_admin_route_belongs_to_a_known_area(): void
    {
        // The map is the permission system: a route with no area would be a screen nobody can
        // reason about. This walks the real route table instead of trusting the list.
        $unmapped = [];

        foreach (app('router')->getRoutes() as $route) {
            $name = $route->getName();
            if ($name && str_starts_with($name, 'admin.') && Permissions::areaFor($name) === null) {
                $unmapped[] = $name;
            }
        }

        $this->assertSame([], $unmapped, 'admin routes with no area: '.implode(', ', $unmapped));
    }
}
