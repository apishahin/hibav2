<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A7 — the steward's avatar was decoration.
 *
 * Reported by the person using the panel: "the admin page's profile — clicking it gives no
 * options". It was a plain `<div>`: no link, no handler, no menu. And with no logout anywhere in
 * the admin layout, a steward had no way to leave the portal at all.
 *
 * These tests are written from that report, not from the markup: does the avatar lead somewhere,
 * is the menu on every steward screen, and does signing out actually end the session.
 */
class StewardAccountMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    /** The screens a steward actually lands on, not just the one in the report. */
    private function screens(): array
    {
        return [
            route('admin.dashboard'),
            route('admin.languages'),
            route('admin.audits'),
            route('admin.users'),
        ];
    }

    public function test_the_avatar_is_a_trigger_on_every_steward_screen(): void
    {
        foreach ($this->screens() as $url) {
            $html = $this->actingAs($this->steward())->get($url)->assertOk()->getContent();

            // Matched as rendered ATTRIBUTES, not as words: the blade comments explain this step
            // and also mention `data-steward-trigger`, which made an earlier version of this test
            // pass even with the dead <div> restored. A test that a comment can satisfy guards
            // nothing.
            $this->assertMatchesRegularExpression('/<button[^>]+data-steward-trigger/', $html,
                "no menu trigger on {$url}");
            $this->assertMatchesRegularExpression('/<div[^>]+data-steward-panel/', $html,
                "no menu panel on {$url}");
            $this->assertStringContainsString('data-steward-menu="dropdown"', $html, "the desktop placement is missing on {$url}");
        }
    }

    public function test_clicking_it_offers_the_things_a_steward_needs(): void
    {
        $html = $this->actingAs($this->steward())->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString(route('profile.show'), $html);
        $this->assertStringContainsString(route('profile.account'), $html);
        $this->assertStringContainsString(route('messages.index'), $html);
        $this->assertStringContainsString(route('admin.settings'), $html);

        // Bangla primary with the English hint, like everywhere else.
        $this->assertStringContainsString('আমার প্রোফাইল', $html);
        $this->assertStringContainsString('My profile', $html);
    }

    public function test_the_panel_can_be_left_at_all(): void
    {
        // The regression this test exists for: there was no logout in the admin layout, and
        // /login bounces a signed-in steward back to the panel.
        $html = $this->actingAs($this->steward())->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString(route('logout'), $html, 'no way out of the steward panel');
        $this->assertStringContainsString('লগআউট', $html);
        $this->assertMatchesRegularExpression(
            '/<form[^>]+action="[^"]*\/logout"[^>]*>.*?@?_token/s',
            $html,
            'signing out is a POST with a CSRF token, not a link'
        );
    }

    public function test_signing_out_from_the_panel_really_ends_the_session(): void
    {
        $this->actingAs($this->steward())
            ->post(route('logout'))
            ->assertRedirect();

        $this->assertGuest();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_a_member_still_has_their_own_menu_and_does_not_get_the_steward_one(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $html = $this->actingAs($member)->get(route('dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('data-account-trigger', $html, 'the member menu is untouched');
        $this->assertDoesNotMatchRegularExpression('/<button[^>]+data-steward-trigger/', $html,
            'steward chrome stays in the panel');
    }
}
