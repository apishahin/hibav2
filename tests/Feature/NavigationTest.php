<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ J + K — the navigation a person actually needs, in the place they look for it.
 *
 * J: the phone bar used to live inside @auth, so a logged-out visitor on a phone had no
 *    navigation at all. It is now present for guests too (with a sign-in cell).
 * K: the round avatar was a plain link to /profile; on a desktop there was no route to
 *    messages, saved gifts, settings or the steward panel from the header at all.
 */
class NavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    public function test_a_guest_on_a_phone_gets_the_bottom_bar_with_a_way_to_sign_in(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('id="mobile-bottom-nav"', $html);
        $this->assertStringContainsString(route('login'), $html);
        // ধাপ O: the label follows the reader. The bar is tight (five cells on a phone), so
        // each cell carries one language — the reader's own.
        $this->assertStringContainsString('Log In', $html);
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()
            ->assertSee('প্রবেশ', false)
            ->assertDontSee('Log In', false);
        // The guest bar must not pretend to be a member bar.
        $this->assertStringNotContainsString('data-path="community-account"', $html);
    }

    public function test_a_member_gets_the_member_cells_and_no_sign_in_cell(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $html = $this->actingAs($member)->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('data-path="community-account"', $html);
        $this->assertStringContainsString('data-path="messages"', $html);
        $this->assertStringNotContainsString('data-path="login"', $html);
    }

    public function test_the_account_menu_holds_every_link_a_member_needs(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $html = $this->actingAs($member)->get(route('home'))->assertOk()->getContent();

        foreach ([
            'id="accountMenu"',                       // the desktop dropdown
            'id="accountSheet"',                      // the phone sheet
            'aria-controls="accountMenu"',
            'aria-expanded="false"',
            'role="menu"',
            route('profile.show'),
            route('dashboard'),
            route('requests.index'),
            route('messages.index'),
            route('saved.index'),
            route('notifications.index'),
            route('honors.show'),
            route('profile.account'),
            route('logout'),
        ] as $needle) {
            $this->assertStringContainsString($needle, $html, "the account menu should carry {$needle}");
        }
    }

    public function test_the_steward_panel_link_only_appears_for_a_steward(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();
        $this->actingAs($member)->get(route('home'))->assertOk()
            ->assertDontSee('Steward panel', false)
            ->assertDontSee('স্টুয়ার্ড প্যানেল', false);

        $this->flushSession();
        $steward = User::where('role', '!=', 'member')->firstOrFail();
        $this->actingAs($steward)->get(route('home'))->assertOk()
            ->assertSee('Steward panel', false)
            ->assertSee(route('admin.dashboard'), false);

        // and in Bangla, where the same row reads in the reader's language
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()
            ->assertSee('স্টুয়ার্ড প্যানেল', false);
    }

    public function test_a_guest_sees_no_account_menu_at_all(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringNotContainsString('id="accountMenu"', $html);
        $this->assertStringNotContainsString('id="accountSheet"', $html);
    }

    public function test_every_link_in_the_menu_opens(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        foreach ([
            route('profile.show'),
            route('dashboard'),
            route('requests.index'),
            route('messages.index'),
            route('saved.index'),
            route('notifications.index'),
            route('honors.show'),
            route('profile.account'),
        ] as $url) {
            $this->actingAs($member)->get($url)->assertOk();
        }
    }
}
