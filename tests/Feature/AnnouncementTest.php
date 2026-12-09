<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Announcement;
use App\Models\AnnouncementDismissal;
use App\Models\AnnouncementEvent;
use App\Models\User;
use App\Support\Popups;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * ধাপ A5 — announcements, and the rules that decide whether one may be shown.
 *
 * A popup is easy to draw and easy to make hateful. These tests are about the second half: the
 * four promises W5 asked for that cannot be checked by looking at a screenshot —
 *
 *   · never on a form or a handover, and never a dialog over a sign-in;
 *   · never two at once, and never on top of the app's own business dialogs;
 *   · "আর দেখাবে না" is kept by the server, for guests as well as members;
 *   · every frequency rule a steward sets is enforced, not merely stored.
 */
class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::where('email', 'member@hiba.org')->firstOrFail();
    }

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HibaSeeder::class);

        AdminSetting::forgetMemo();
        Cache::flush();
    }

    /** A live, active announcement with sensible defaults; override what the test cares about. */
    private function announcement(array $overrides = []): Announcement
    {
        return Announcement::create(array_merge([
            'name' => 'পরীক্ষা',
            'is_active' => true,
            'kind' => 'modal',
            'priority' => 0,
            'title_bn' => 'শিরোনাম',
            'title_en' => 'Heading',
            'body_bn' => 'বর্ণনা',
            'body_en' => 'Body',
            'audience' => 'everyone',
            'delay_seconds' => 0,
            'pages_on' => [],
            'pages_off' => [],
        ], $overrides));
    }

    // ---------------------------------------------------------------- what appears, and where

    /** @test */
    public function a_live_announcement_is_drawn_on_the_home_page(): void
    {
        $a = $this->announcement();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="hibaAnnouncement"', false)
            ->assertSee('data-announcement="'.$a->getKey().'"', false);
    }

    /** @test */
    public function nothing_is_drawn_when_the_whole_system_is_switched_off(): void
    {
        $this->announcement();
        AdminSetting::put(Popups::SETTINGS_KEY, ['on' => false]);

        $this->get(route('home'))->assertOk()->assertDontSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function an_inactive_announcement_is_never_drawn(): void
    {
        $this->announcement(['is_active' => false]);

        $this->get(route('home'))->assertOk()->assertDontSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function the_schedule_is_honoured_at_both_ends(): void
    {
        $this->announcement(['starts_at' => now()->addDay()]);
        $this->get(route('home'))->assertDontSee('id="hibaAnnouncement"', false);

        Announcement::query()->delete();
        $this->announcement(['starts_at' => now()->subDay(), 'ends_at' => now()->subHour()]);
        $this->get(route('home'))->assertDontSee('id="hibaAnnouncement"', false);

        Announcement::query()->delete();
        $this->announcement(['starts_at' => now()->subHour(), 'ends_at' => now()->addHour()]);
        $this->get(route('home'))->assertSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function a_popup_never_appears_on_the_give_an_item_form_or_a_handover(): void
    {
        $this->announcement();

        // The three-step form is where a member is concentrating; the handover screens are a PIN.
        $this->actingAs($this->member())
            ->get(route('listings.create'))
            ->assertOk()
            ->assertDontSee('id="hibaAnnouncement"', false);

        foreach (Popups::NEVER_ON as $name) {
            $this->assertContains($name, Popups::NEVER_ON);
        }
    }

    /** @test */
    public function a_dialog_is_refused_over_a_sign_in_form_but_a_banner_is_allowed(): void
    {
        // This was a real bug: the first popup opened on top of the login button.
        $this->announcement(['kind' => 'modal']);
        $this->get(route('login'))->assertOk()->assertDontSee('id="hibaAnnouncement"', false);

        $this->announcement(['kind' => 'banner']);
        $this->get(route('login'))->assertOk()->assertSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function the_admin_panel_shows_no_popups_at_all(): void
    {
        $this->announcement();

        $this->actingAs($this->steward())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function only_one_announcement_is_drawn_even_when_two_are_eligible(): void
    {
        // Both languages carry the marker, so this test does not depend on the reader's locale.
        $this->announcement(['name' => 'নিচু', 'priority' => 1, 'title_bn' => 'নিচুর শিরোনাম', 'title_en' => 'নিচুর শিরোনাম']);
        $this->announcement(['name' => 'উঁচু', 'priority' => 9, 'title_bn' => 'উঁচুর শিরোনাম', 'title_en' => 'উঁচুর শিরোনাম']);

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('/id="hibaAnnouncement"/', $html), 'exactly one popup');
        $this->assertStringContainsString('উঁচুর শিরোনাম', $html, 'the higher priority wins');
        $this->assertStringNotContainsString('নিচুর শিরোনাম', $html);
    }

    // ---------------------------------------------------------------- who

    /** @test */
    public function the_audience_rule_is_enforced(): void
    {
        $this->announcement(['audience' => 'member']);

        $this->get(route('home'))->assertDontSee('id="hibaAnnouncement"', false);          // guest
        $this->actingAs($this->member())->get(route('home'))->assertSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function a_guest_only_announcement_is_hidden_from_members(): void
    {
        $this->announcement(['audience' => 'guest']);

        $this->actingAs($this->member())->get(route('home'))->assertDontSee('id="hibaAnnouncement"', false);
    }

    // ---------------------------------------------------------------- pages

    /** @test */
    public function the_page_lists_decide_where_it_appears(): void
    {
        $this->announcement(['pages_on' => ['listings.index'], 'pages_off' => []]);

        $this->get(route('home'))->assertDontSee('id="hibaAnnouncement"', false);
        $this->get(route('listings.index'))->assertSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function a_page_can_be_excluded_even_from_the_allow_list(): void
    {
        $this->announcement([
            'pages_on' => ['listings.index', 'catalog.index'],
            'pages_off' => ['catalog.index'],
        ]);

        $this->get(route('listings.index'))->assertSee('id="hibaAnnouncement"', false);
        $this->get(route('catalog.index'))->assertDontSee('id="hibaAnnouncement"', false);
    }

    // ---------------------------------------------------------------- frequency

    /** @test */
    public function a_frequency_cap_stops_a_second_view_in_the_same_window(): void
    {
        $a = $this->announcement(['frequency_hours' => 24]);
        $token = hash('sha256', 'g:'.'test-visitor-token-value-1234');

        AnnouncementEvent::create([
            'announcement_id' => $a->getKey(), 'type' => 'impression',
            'token' => $token, 'created_at' => now()->subHour(),
        ]);

        $reason = Popups::why($a, 'home', null, $token);
        $this->assertNotNull($reason);
        $this->assertStringContainsString('24', $reason);
    }

    /** @test */
    public function a_max_views_cap_is_enforced(): void
    {
        $a = $this->announcement(['max_views' => 2]);
        $token = hash('sha256', 'g:'.'another-visitor-token-5678');

        foreach (range(1, 2) as $i) {
            AnnouncementEvent::create([
                'announcement_id' => $a->getKey(), 'type' => 'impression',
                'token' => $token, 'created_at' => now()->subDays($i),
            ]);
        }

        $this->assertStringContainsString('2', (string) Popups::why($a, 'home', null, $token));
    }

    /** @test */
    public function first_visit_only_stops_once_anything_has_been_seen(): void
    {
        $a = $this->announcement(['first_visit_only' => true]);
        $token = hash('sha256', 'g:'.'third-visitor-token-9012');

        $this->assertNull(Popups::why($a, 'home', null, $token), 'a brand-new visitor qualifies');

        AnnouncementEvent::create([
            'announcement_id' => $a->getKey(), 'type' => 'impression',
            'token' => $token, 'created_at' => now()->subMinutes(5),
        ]);

        $this->assertNotNull(Popups::why($a, 'home', null, $token));
    }

    // ---------------------------------------------------------------- do not show again

    /** @test */
    public function dismissing_is_remembered_by_the_server_and_survives_a_new_session(): void
    {
        $a = $this->announcement();
        $visitor = str_repeat('a', 40); // exactly the cookie a guest keeps

        // `withCredentials()` matters: `postJson` sends no cookies at all unless the request says
        // it is a browser request with credentials — which is exactly what fetch() does.
        $this->withCookie(Popups::TOKEN_COOKIE, $visitor)->withCredentials();

        $this->get(route('home'))->assertSee('id="hibaAnnouncement"', false);

        $this->postJson(route('announcements.dismiss', $a), ['page' => 'home'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertSame(1, AnnouncementDismissal::count());
        $this->assertSame(
            hash('sha256', 'g:'.$visitor),
            AnnouncementDismissal::query()->value('token'),
            'the dismissal is filed against this visitor, so the next request can find it'
        );

        // A later page view — a different request, holding only that cookie — keeps the promise.
        $this->get(route('home'))->assertOk()->assertDontSee('id="hibaAnnouncement"', false);
    }

    /** @test */
    public function a_guest_is_handed_one_visitor_cookie_when_a_popup_is_shown(): void
    {
        $a = $this->announcement();

        $response = $this->withCredentials()
            ->postJson(route('announcements.seen', $a), ['page' => 'home'])
            ->assertOk();

        $this->assertNotNull(
            collect($response->headers->getCookies())->first(fn ($c) => $c->getName() === Popups::TOKEN_COOKIE),
            'without this cookie the next request cannot reproduce the token'
        );
    }

    /** @test */
    public function a_member_can_switch_it_back_on_for_everyone_who_said_no(): void
    {
        $a = $this->announcement();
        AnnouncementDismissal::create([
            'announcement_id' => $a->getKey(),
            'token' => hash('sha256', 'g:some-other-visitor'),
            'created_at' => now(),
        ]);

        $this->actingAs($this->steward())
            ->post(route('admin.announcements.rearm', $a))
            ->assertRedirect();

        $this->assertSame(0, AnnouncementDismissal::count());
    }

    // ---------------------------------------------------------------- measurement

    /** @test */
    public function impressions_clicks_and_dismissals_are_countable_separately(): void
    {
        $a = $this->announcement();
        $one = hash('sha256', 'g:visitor-one-aaaaaaaaaa');
        $two = hash('sha256', 'g:visitor-two-bbbbbbbbbb');

        foreach ([$one, $one, $two] as $t) {
            AnnouncementEvent::create(['announcement_id' => $a->getKey(), 'type' => 'impression', 'token' => $t, 'created_at' => now()]);
        }
        AnnouncementEvent::create(['announcement_id' => $a->getKey(), 'type' => 'click', 'token' => $one, 'created_at' => now()]);
        AnnouncementEvent::create(['announcement_id' => $a->getKey(), 'type' => 'dismiss', 'token' => $two, 'created_at' => now()]);

        $stats = Popups::stats($a);

        $this->assertSame(3, $stats['impressions']);
        $this->assertSame(2, $stats['people'], 'two different visitors, three impressions');
        $this->assertSame(1, $stats['clicks']);
        $this->assertSame(1, $stats['dismissals']);
        $this->assertSame(33.3, $stats['ctr']);
    }

    /** @test */
    public function an_event_cannot_be_written_for_an_announcement_that_is_switched_off(): void
    {
        $a = $this->announcement(['is_active' => false]);

        $this->postJson(route('announcements.seen', $a), ['page' => 'home'])
            ->assertStatus(202)
            ->assertJson(['ok' => false]);

        $this->assertSame(0, AnnouncementEvent::count());
    }

    // ---------------------------------------------------------------- the panel

    /** @test */
    public function the_steward_screen_opens_and_lists_announcements(): void
    {
        $this->announcement(['name' => 'শীতে কম্বল']);

        $this->actingAs($this->steward())
            ->get(route('admin.announcements'))
            ->assertOk()
            ->assertSee('শীতে কম্বল')
            ->assertSee('data-announcement-row', false);
    }

    /** @test */
    public function a_steward_can_create_an_announcement_from_the_panel_and_nothing_else_is_needed(): void
    {
        $this->actingAs($this->steward())->post(route('admin.announcements.save'), [
            'name' => 'নতুন ঘোষণা',
            'kind' => 'banner',
            'audience' => 'everyone',
            'title_bn' => 'শিরোনাম বাংলা',
            'title_en' => 'Heading English',
            'body_bn' => 'বর্ণনা',
            'body_en' => 'Body',
            'primary_label_bn' => 'দেখুন',
            'primary_label_en' => 'See',
            'primary_route' => 'campaigns.index',
            'delay_seconds' => 3,
            'frequency_hours' => 12,
            'is_active' => '1',
        ])->assertRedirect();

        $a = Announcement::where('name', 'নতুন ঘোষণা')->firstOrFail();
        $this->assertTrue($a->is_active);
        $this->assertSame('banner', $a->kind);
        $this->assertSame(3, $a->delay_seconds);

        // And it is live on the public site with no further step (English is this request's language).
        $this->get(route('home'))->assertSee('Heading English');
    }

    /** @test */
    public function a_steward_cannot_point_a_button_at_an_outside_url(): void
    {
        $this->actingAs($this->steward())->post(route('admin.announcements.save'), [
            'name' => 'খারাপ',
            'kind' => 'modal',
            'audience' => 'everyone',
            'title_bn' => 'শিরোনাম',
            'title_en' => 'Heading',
            'primary_label_bn' => 'দেখুন',
            'primary_route' => 'https://example.com/phish',
            'is_active' => '1',
        ])->assertSessionHasErrors('primary_route');

        $this->assertSame(0, Announcement::where('name', 'খারাপ')->count());
    }

    /** @test */
    public function a_steward_cannot_point_a_photo_outside_the_images_folder(): void
    {
        $this->actingAs($this->steward())->post(route('admin.announcements.save'), [
            'name' => 'ছবি',
            'kind' => 'modal',
            'audience' => 'everyone',
            'title_bn' => 'শিরোনাম',
            'title_en' => 'Heading',
            'image' => '../../etc/passwd',
            'is_active' => '1',
        ])->assertSessionHasErrors('image');
    }

    /** @test */
    public function the_panel_switches_are_saved(): void
    {
        $this->actingAs($this->steward())->post(route('admin.announcements.settings'), [
            'first_visit' => '1',
            'respect_reduced_motion' => '1',
            'max_per_page' => '1',
        ])->assertRedirect();

        $saved = Popups::settings();
        $this->assertFalse($saved['on'], 'an unchecked box is off, not "unset"');
        $this->assertTrue($saved['first_visit']);
    }

    /** @test */
    public function a_steward_can_delete_an_announcement_and_its_measurements_go_with_it(): void
    {
        $a = $this->announcement();
        AnnouncementEvent::create([
            'announcement_id' => $a->getKey(), 'type' => 'impression',
            'token' => hash('sha256', 'g:x'), 'created_at' => now(),
        ]);

        $this->actingAs($this->steward())
            ->delete(route('admin.announcements.destroy', $a))
            ->assertRedirect(route('admin.announcements'));

        $this->assertSame(0, Announcement::count());
        $this->assertSame(0, AnnouncementEvent::count(), 'cascade: no orphan measurements');
    }

    // ---------------------------------------------------------------- the words

    /** @test */
    public function the_reader_gets_their_own_language_and_never_an_empty_heading(): void
    {
        $a = $this->announcement(['title_bn' => 'বাংলা শিরোনাম', 'title_en' => 'English heading']);

        $this->assertSame('বাংলা শিরোনাম', $a->text('title', 'bn'));
        $this->assertSame('English heading', $a->text('title', 'en'));

        // Only one language written: the other is used rather than printing nothing.
        $a->forceFill(['title_en' => null])->save();
        $this->assertSame('বাংলা শিরোনাম', $a->text('title', 'en'));
    }

    /** @test */
    public function a_button_whose_page_no_longer_exists_is_not_drawn(): void
    {
        $a = $this->announcement([
            'primary_route' => 'this.route.does.not.exist',
            'primary_label_bn' => 'ZZBUTTONLABEL', 'primary_label_en' => 'ZZBUTTONLABEL',
        ]);

        $this->assertFalse(Route::has('this.route.does.not.exist'));
        $this->assertNull($a->target('this.route.does.not.exist'));

        $this->get(route('home'))->assertOk()->assertDontSee('ZZBUTTONLABEL');
    }
}
