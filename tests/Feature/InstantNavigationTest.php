<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Listing;
use App\Models\User;
use App\Support\RequestLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * ধাপ M — pages stay fast, and the speed work is invisible to the member.
 *
 * Two promises are pinned here:
 *
 *  1. The layout ships the navigation helpers (prefetch hint, progress bar, view-transition
 *     rule) on a normal page, and they are plain `<a>` tags behind all of it — clicking a gift
 *     is still a real page load, a form still posts, and the back button is the browser's.
 *
 *  2. A listing page does not repeat work per card. The member's request-limit verdict used to
 *     be recomputed for all thirteen gift cards (thirteen handover queries, thirteen cache
 *     reads); it is now one answer per page, and the numbers on the page are unchanged.
 */
class InstantNavigationTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->member = User::where('email', 'member@hiba.org')->firstOrFail();

        // The seeded member ships with a live handover; the pages below are about navigation,
        // not about the request rules, so the demo handover is stood down.
        \App\Models\Handover::query()->update(['status' => 'cancelled']);
        RequestLimit::forgetVerdicts();
        AdminSetting::forgetMemo();
    }

    // ------------------------------------------------------------------ the layout contract

    public function test_a_normal_page_ships_the_speed_helpers_without_becoming_an_app(): void
    {
        $html = $this->actingAs($this->member)->get(route('listings.index'))->assertOk()->getContent();

        $this->assertStringContainsString('id="hiba-progress"', $html, 'the top progress bar is missing');
        $this->assertStringContainsString('speculationrules', $html, 'the prefetch rules are missing');
        $this->assertStringContainsString('@view-transition', $html, 'the view-transition rule is missing');

        // Not a SPA: no client-side router is loaded, and the gift links are still real anchors.
        $this->assertStringNotContainsString('turbo-frame', $html);
        $this->assertStringNotContainsString('wire:navigate', $html);
        $this->assertMatchesRegularExpression('/<a [^>]*href="[^"]*\/listings\//', $html);
    }

    public function test_the_admin_side_gets_the_same_helpers(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        $html = $this->actingAs($steward)->get('/admin')->assertOk()->getContent();

        $this->assertStringContainsString('id="hiba-progress"', $html);
        $this->assertStringContainsString('speculationrules', $html);
    }

    public function test_the_prefetch_rules_leave_logout_and_the_admin_writes_alone(): void
    {
        $html = $this->actingAs($this->member)->get('/listings')->assertOk()->getContent();

        // Prefetching these would either change state or leak a steward's screen.
        $this->assertStringContainsString('href_matches": "/logout"', $html);
        $this->assertStringContainsString('href_matches": "/admin/*"', $html);
        $this->assertStringContainsString('data-no-prefetch', $html);
    }

    // ------------------------------------------------------------------ no escaped markup

    public function test_the_trust_line_reaches_the_card_as_a_glyph_not_as_text(): void
    {
        // User::trustLine() returns icon markup by design, so a `{{ }}` in a view prints the
        // markup itself. That shipped on the gift card for one round: every donor line read
        // `<span class="material-symbols-outlined …">star</span> • 42 shared`.
        $html = $this->actingAs($this->member)->get('/listings')->assertOk()->getContent();

        $this->assertStringNotContainsString('&lt;span', $html, 'escaped markup is on the page again');
        $this->assertStringNotContainsString('&lt;', $html, 'some helper markup is being printed as text');
        $this->assertMatchesRegularExpression(
            '/material-symbols-outlined[^>]*>star</',
            $html,
            'the star glyph itself should still be there'
        );
    }

    public function test_a_public_profile_prints_the_trust_line_the_same_way(): void
    {
        $html = $this->actingAs($this->member)->get('/neighbours/1')->assertOk()->getContent();

        $this->assertStringNotContainsString('&lt;span', $html);
    }

    // ------------------------------------------------------------------ one verdict per page

    public function test_a_listing_page_asks_the_request_limit_question_once_not_once_per_card(): void
    {
        $cards = substr_count(
            $this->actingAs($this->member)->get('/listings')->assertOk()->getContent(),
            'data-gift-card'
        );

        $this->assertGreaterThan(3, $cards, 'the grid should be showing several gift cards for this to mean anything');

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($this->member)->get('/listings')->assertOk();
        $log = DB::getQueryLog();
        DB::disableQueryLog();

        $handoverQueries = collect($log)
            ->filter(fn ($q) => str_contains($q['query'], 'from "handovers"'))
            ->count();

        $this->assertLessThan(3, $handoverQueries, 'the open-handover question is being asked per card again');
    }

    public function test_the_verdict_still_answers_truthfully_after_the_memo_is_cleared(): void
    {
        $allowed = RequestLimit::check($this->member);
        $this->assertTrue($allowed['allowed']);

        // A live handover appears (as it would when a steward approves one in another tab).
        $listing = Listing::whereNotNull('published_at')->firstOrFail();
        \App\Models\Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $listing->user_id,
            'recipient_id' => $this->member->id,
            'status' => 'scheduled',
            'method' => 'safe_hub',
            'safe_hub_id' => \App\Models\SafeHub::query()->value('id'),
            'verification_pin' => '0000',
            'qr_auth_token' => 'test-token',
            'scheduled_at' => now()->addDay(),
        ]);

        // The model event clears the memo, so the very next ask tells the truth.
        $this->assertFalse(RequestLimit::check($this->member)['allowed']);
    }

    public function test_the_settings_table_is_read_once_per_request(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($this->member)->get('/profile')->assertOk();
        $log = DB::getQueryLog();
        DB::disableQueryLog();

        $settingQueries = collect($log)
            ->filter(fn ($q) => str_contains($q['query'], 'from "admin_settings"'))
            ->count();

        // Four settings are asked on every request (maintenance, session lifetime, idle
        // timeout, 2FA) plus the layout's own — that was eight single-row reads.
        $this->assertLessThan(3, $settingQueries, 'admin_settings is being read row by row again');
    }
}
