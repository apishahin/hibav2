<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\User;
use App\Support\Lang;
use App\Support\UiStrings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * ধাপ O — the interface speaks Bangla, and the steward can reword it.
 *
 * What is pinned here:
 *
 *  1. the order a language is decided in — the visit's choice, then the member's saved
 *     preference, then the platform default the steward set, then English;
 *  2. switching writes both places (session for this visit, `users.locale` for the next one)
 *     and a guest's choice becomes theirs when they sign in;
 *  3. the reader's language is the primary line and the other language becomes the hint —
 *     never both as one blob, and never a hint when there is nothing different to say;
 *  4. the steward's editor: search, reword, the screen changes on the next load, and an empty
 *     box puts the shipped wording back.
 */
class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->member = User::where('email', 'member@hiba.org')->firstOrFail();
        Cache::flush();
        AdminSetting::forgetMemo();
        UiStrings::forget();
    }

    // ------------------------------------------------------------------ deciding the language

    public function test_english_is_the_platform_default_and_bangla_is_chosen_not_guessed(): void
    {
        $this->assertSame('en', Lang::current());

        $this->withSession(['locale' => 'bn']);
        $this->assertSame('bn', Lang::current());
    }

    public function test_the_members_saved_choice_wins_over_the_platform_default(): void
    {
        $this->member->forceFill(['locale' => 'bn'])->save();

        $this->actingAs($this->member->fresh());
        $this->assertSame('bn', Lang::current());
    }

    public function test_the_visit_choice_wins_over_the_members_saved_choice(): void
    {
        $this->member->forceFill(['locale' => 'en'])->save();

        $this->actingAs($this->member->fresh());
        $this->withSession(['locale' => 'bn']);

        $this->assertSame('bn', Lang::current());
    }

    public function test_the_stewards_default_reaches_members_who_never_chose(): void
    {
        AdminSetting::put('locale.default', 'bn');
        AdminSetting::forgetMemo();

        $guest = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('উপহার দেখুন', $guest, 'a Bangla default should render the Bangla labels');
    }

    public function test_a_string_the_platform_never_heard_of_falls_back_to_english(): void
    {
        $this->withSession(['locale' => 'fr']);

        $this->assertSame('en', Lang::current());
    }

    public function test_the_language_is_decided_after_the_session_starts(): void
    {
        // Regression: the middleware was prepended to the web group, ahead of StartSession, so
        // it read an empty session. Labels looked right (views run later) but `<html lang>` fell
        // back to English on a Bangla page. Buying a ticket here so it cannot come back.
        $stack = app(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups()['web'];

        $localeAt = array_search(\App\Http\Middleware\SetLocale::class, $stack, true);
        $sessionAt = array_search(\Illuminate\Session\Middleware\StartSession::class, $stack, true);

        $this->assertNotFalse($localeAt, 'SetLocale should be in the web group');
        $this->assertNotFalse($sessionAt, 'StartSession should be in the web group');
        $this->assertGreaterThan($sessionAt, $localeAt, 'the language cannot be read before the session exists');
    }

    // ------------------------------------------------------------------ switching

    public function test_switching_language_writes_the_visit_and_the_member_row(): void
    {
        $this->actingAs($this->member);

        $this->get(route('locale.switch', 'bn'))->assertRedirect();

        $this->assertSame('bn', session('locale'));
        $this->assertSame('bn', $this->member->fresh()->locale);
    }

    public function test_a_guest_choice_becomes_theirs_when_they_sign_in(): void
    {
        // Guest picks Bangla, then signs in.
        $this->get(route('locale.switch', 'bn'))
            ->assertRedirect();

        $this->post(route('login'), [
            'email' => $this->member->email,
            'password' => 'password',
        ]);

        $this->assertSame('bn', $this->member->fresh()->locale,
            'the choice made before signing in should be remembered for next time');
    }

    public function test_an_unknown_language_is_a_404_not_a_silent_no_op(): void
    {
        $this->get('/locale/fr')->assertNotFound();
    }

    // ------------------------------------------------------------------ two faces, in order

    public function test_the_reader_language_is_primary_and_the_other_language_is_the_hint(): void
    {
        $english = Lang::pair('Browse items', 'উপহার দেখুন', 'en');
        $this->assertSame('Browse items', $english['primary']);
        $this->assertSame('উপহার দেখুন', $english['hint']);
        $this->assertSame('bn', $english['hintLang']);

        $bangla = Lang::pair('Browse items', 'উপহার দেখুন', 'bn');
        $this->assertSame('উপহার দেখুন', $bangla['primary']);
        $this->assertSame('Browse items', $bangla['hint']);
        $this->assertSame('en', $bangla['hintLang']);
    }

    public function test_identical_text_on_both_sides_is_one_label_not_two(): void
    {
        $pair = Lang::pair('Hiba', 'Hiba', 'en');

        $this->assertSame('Hiba', $pair['primary']);
        $this->assertNull($pair['hint']);
    }

    public function test_a_missing_translation_falls_back_instead_of_printing_a_blank(): void
    {
        $pair = Lang::pair('Saved gifts', null, 'bn');
        $this->assertSame('Saved gifts', $pair['primary'], 'Bangla reader, no Bangla text: show the English rather than nothing');

        $pair = Lang::pair(null, 'সংরক্ষিত উপহার', 'en');
        $this->assertSame('সংরক্ষিত উপহার', $pair['primary']);
    }

    public function test_numbers_and_dates_follow_the_language(): void
    {
        $this->assertSame('1,240', Lang::number(1240, 'en'));
        $this->assertSame('১,২৪০', Lang::number(1240, 'bn'));
        $this->assertSame('9 Dec 2026', Lang::date('2026-12-09', 'short', 'en'));
        $this->assertSame('৯ ডিসে ২০২৬', Lang::date('2026-12-09', 'short', 'bn'));
    }

    public function test_a_gift_card_says_how_old_it_is_in_the_readers_language(): void
    {
        $this->assertSame('just now', Lang::ago(now(), 'en'));
        $this->assertSame('এইমাত্র', Lang::ago(now(), 'bn'));
        $this->assertSame('2 days ago', Lang::ago(now()->subDays(2), 'en'));
        $this->assertSame('২ দিন আগে', Lang::ago(now()->subDays(2), 'bn'));
    }

    // ------------------------------------------------------------------ the rendered screen

    public function test_the_shell_switches_language_end_to_end(): void
    {
        $english = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Browse Items', $english);
        $this->assertStringContainsString('Zero fees, zero profit', $english);

        $bangla = $this->withSession(['locale' => 'bn'])->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('উপহার দেখুন', $bangla, 'the header navigation should be Bangla');
        $this->assertStringContainsString('কোনো ফি নেই', $bangla, 'the footer promise should be Bangla');
        $this->assertStringContainsString('<html lang="bn">', $bangla, 'the document itself should be tagged Bangla');
        $this->assertStringContainsString('lang="bn"', $bangla, 'and the Bangla lines tagged as Bangla');
        $this->assertStringContainsString('lang="en"', $bangla, 'and the English hint should be tagged as English');
    }

    public function test_the_browse_page_and_its_cards_switch_language(): void
    {
        $bangla = $this->actingAs($this->member)->withSession(['locale' => 'bn'])
            ->get('/listings')->assertOk()->getContent();

        $this->assertStringContainsString('অনুরোধ', $bangla, 'the card action should be Bangla');
        $this->assertStringContainsString('ধন্যবাদ দিন', $bangla);
        $this->assertStringContainsString('সচল উপহার', $bangla);
    }

    public function test_the_category_row_speaks_the_readers_language(): void
    {
        // The column existed from the first batch and was never filled, so a Bangla page showed
        // "Winter Warmth" above Bangla gifts. Both the seeder and a data migration fill it now.
        $this->assertSame('শীতের উষ্ণতা', \App\Models\Category::where('slug', 'winter_warmth')->value('label_bn'));

        $bangla = $this->actingAs($this->member)->withSession(['locale' => 'bn'])
            ->get('/listings')->assertOk()->getContent();

        $this->assertStringContainsString('শীতের উষ্ণতা', $bangla);
        $this->assertStringNotContainsString('>Winter Warmth<', $bangla);
    }

    // ------------------------------------------------------------------ the steward's editor

    public function test_the_steward_can_find_a_string_in_either_language(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        // by English word
        $byEnglish = $this->actingAs($steward)->get('/admin/languages?q=browse items')->assertOk()->getContent();
        $this->assertStringContainsString('nav.browse', $byEnglish);

        // by Bangla word
        $byBangla = $this->actingAs($steward)->get('/admin/languages?q=উপহার দেখুন')->assertOk()->getContent();
        $this->assertStringContainsString('nav.browse', $byBangla);

        // and a word nobody uses finds nothing, said plainly
        $none = $this->actingAs($steward)->get('/admin/languages?q=zzzz')->assertOk()->getContent();
        $this->assertStringNotContainsString('nav.browse', $none);
        $this->assertStringContainsString('Nothing matches', $none);
    }

    public function test_a_reworded_label_changes_the_screen_on_the_next_load(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        $response = $this->actingAs($steward)->post(route('admin.languages.strings.save'), [
            'strings' => [
                'nav.browse' => ['en' => 'Find a gift', 'bn' => 'উপহার খুঁজে নিন'],
            ],
        ]);
        $response->assertRedirect();

        UiStrings::forget();

        $this->assertSame('Find a gift', UiStrings::get('nav.browse', 'en'));
        $this->assertSame('উপহার খুঁজে নিন', UiStrings::get('nav.browse', 'bn'));

        // a member now reads the steward's wording, not the shipped one
        $html = $this->actingAs($this->member)->get('/listings')->assertOk()->getContent();
        $this->assertStringContainsString('Find a gift', $html);
        $this->assertStringNotContainsString('>Browse Items<', $html);
    }

    public function test_an_empty_box_puts_the_shipped_wording_back(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        UiStrings::save(['nav.browse' => ['en' => 'Find a gift', 'bn' => 'উপহার খুঁজে নিন']]);
        $this->assertTrue(UiStrings::isOverridden('nav.browse'));

        // the steward clears both boxes
        $this->actingAs($steward)->post(route('admin.languages.strings.save'), [
            'strings' => ['nav.browse' => ['en' => '', 'bn' => '']],
        ])->assertRedirect();

        UiStrings::forget();

        $this->assertFalse(UiStrings::isOverridden('nav.browse'), 'an emptied box should leave no override behind');
        $this->assertSame('Browse Items', UiStrings::get('nav.browse', 'en'));
    }

    public function test_reset_puts_every_label_back_at_once(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        UiStrings::save([
            'nav.browse' => ['en' => 'Find a gift'],
            'nav.safety' => ['en' => 'Be safe'],
        ]);
        $this->assertSame(2, UiStrings::coverage()['edited']);

        $this->actingAs($steward)->post(route('admin.languages.strings.reset'))->assertRedirect();

        UiStrings::forget();
        $this->assertSame(0, UiStrings::coverage()['edited']);
    }

    public function test_only_a_steward_can_reword_the_interface(): void
    {
        $this->actingAs($this->member)
            ->post(route('admin.languages.strings.save'), ['strings' => ['nav.browse' => ['en' => 'Hacked']]])
            ->assertForbidden();

        $this->assertSame('Browse Items', UiStrings::get('nav.browse', 'en'));
    }

    public function test_the_editor_states_its_coverage_instead_of_claiming_it(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();
        $html = $this->actingAs($steward)->get('/admin/languages')->assertOk()->getContent();

        $coverage = UiStrings::coverage();
        $this->assertSame(count(UiStrings::CATALOGUE), $coverage['total']);
        $this->assertStringContainsString($coverage['both'].' of '.$coverage['total'].' in both languages', $html);

        // every key in the catalogue is listed, and every one carries both languages
        $this->assertGreaterThan(80, $coverage['total']);
        $this->assertSame($coverage['total'], $coverage['both']);
    }
}
