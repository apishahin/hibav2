<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\User;
use App\Support\HomeLayout;
use App\Support\ImpactNumbers;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A4 — the home page is a setting, not a file.
 *
 * Each test below asks the same question in a different way: if a steward changes this on the
 * admin screen, does the public page actually change — and does the page stay standing if the
 * stored value is nonsense, missing, or a hundred characters of someone's cat name.
 */
class HomePageCustomisationTest extends TestCase
{
    use RefreshDatabase;

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HibaSeeder::class);

        // RefreshDatabase rolls the rows back, but AdminSetting keeps a per-request static memo and a
        // cache entry; in a single PHP process both outlive the rollback. Without this line an
        // assertion can read the previous test's settings and quietly pass for the wrong reason.
        AdminSetting::forgetMemo();
        cache()->flush();
    }

    // ------------------------------------------------------------------ access

    public function test_the_home_page_editor_is_for_stewards_only(): void
    {
        $this->get(route('admin.homepage'))->assertRedirect();          // guest
        $this->actingAs(User::where('email', 'member@hiba.org')->firstOrFail())
            ->get(route('admin.homepage'))->assertForbidden();

        $this->actingAs($this->steward())->get(route('admin.homepage'))->assertOk()
            ->assertSee('Home Page');
    }

    public function test_a_non_steward_cannot_post_any_of_the_three_forms(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->actingAs($member)->post(route('admin.homepage.hero'), [])->assertForbidden();
        $this->actingAs($member)->post(route('admin.homepage.counters'), [])->assertForbidden();
        $this->actingAs($member)->post(route('admin.homepage.sections'), [])->assertForbidden();
    }

    // -------------------------------------------------------------------- hero

    public function test_editing_the_hero_changes_the_public_page(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.hero'), [
            'title_bn' => 'প্রতিবেশীর জন্য, প্রতিবেশীর হাতে',
            'title_en' => 'From neighbour to neighbour',
            'subtitle_bn' => 'নতুন উপ-শিরোনাম',
            'subtitle_en' => 'A new subtitle',
            'body_bn' => 'নতুন বর্ণনা',
            'body_en' => 'New body copy',
            'eyebrow_bn' => 'নাগরিক নেটওয়ার্ক',
            'eyebrow_en' => 'Civic network',
            'photo' => 'eb491abf17c5.jpg',
            'primary_button' => 'listings.create',
            'secondary_button' => 'listings.index',
            'secondary_on' => '1',
        ])->assertRedirect();

        $page = $this->get('/');
        $page->assertOk();
        $page->assertSee('প্রতিবেশীর জন্য, প্রতিবেশীর হাতে');
        $page->assertSee('From neighbour to neighbour');
        $page->assertSee('নতুন উপ-শিরোনাম');
    }

    public function test_the_hero_photo_must_be_a_bare_filename(): void
    {
        $base = [
            'title_bn' => 'শিরোনাম', 'title_en' => 'Title',
            'photo' => 'eb491abf17c5.jpg',
            'primary_button' => 'listings.create', 'secondary_button' => 'listings.index',
        ];

        foreach (['../../etc/passwd', 'https://evil.example/x.jpg', 'images/hero.jpg', 'hero.php'] as $bad) {
            $this->actingAs($this->steward())
                ->post(route('admin.homepage.hero'), ['photo' => $bad] + $base)
                ->assertSessionHasErrors('photo');
        }

        $this->assertNull(AdminSetting::get('home.hero'), 'a refused photo must not be stored');
    }

    public function test_a_hero_button_must_be_one_of_the_routes_the_app_ships(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.hero'), [
            'title_bn' => 'শিরোনাম', 'title_en' => 'Title',
            'photo' => 'eb491abf17c5.jpg',
            'primary_button' => 'https://evil.example/steal',
            'secondary_button' => 'listings.index',
        ])->assertSessionHasErrors('primary_button');
    }

    public function test_the_second_button_can_be_switched_off(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.hero'), [
            'title_bn' => 'শিরোনাম', 'title_en' => 'Title',
            'photo' => 'eb491abf17c5.jpg',
            'primary_button' => 'listings.create', 'secondary_button' => 'listings.index',
            // no secondary_on
        ])->assertRedirect();

        $this->assertFalse(HomeLayout::hero()['secondary_on']);
        $html = $this->get('/')->getContent();

        // Assert on the marker, not the URL: the same URL legitimately appears in the top navigation,
        // so `str_contains(route(...))` would be a false negative waiting to happen.
        $this->assertStringNotContainsString('data-hero-secondary', $html);
    }

    public function test_the_second_button_renders_when_it_is_on(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.hero'), [
            'title_bn' => 'শিরোনাম', 'title_en' => 'Title',
            'photo' => 'eb491abf17c5.jpg',
            'primary_button' => 'listings.create', 'secondary_button' => 'listings.index',
            'secondary_on' => '1',
        ])->assertRedirect();

        $this->assertTrue(HomeLayout::hero()['secondary_on']);
        $this->assertStringContainsString('data-hero-secondary', $this->get('/')->getContent());
    }

    // ---------------------------------------------------------------- counters

    public function test_a_live_counter_shows_the_database_and_refuses_a_typed_number(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.counters'), [
            'counters' => [
                'gifts' => ['on' => '1', 'mode' => 'live', 'value' => 99999, 'label_bn' => 'উপহার প্রস্তুত', 'note_bn' => 'এখনই'],
                'given' => ['on' => '1', 'mode' => 'live'],
                'neighbours' => ['on' => '1', 'mode' => 'live'],
                'hubs' => ['on' => '1', 'mode' => 'live'],
            ],
        ])->assertRedirect();

        $live = ImpactNumbers::all();
        $gifts = collect(ImpactNumbers::counters())->firstWhere('key', 'gifts');

        $this->assertTrue($gifts['live']);
        $this->assertSame($live['live_gifts'], $gifts['value'], 'a live tile can only show what the database holds');
        $this->assertNotSame(99999, $gifts['value']);
    }

    public function test_a_promotional_counter_is_labelled_promotional_on_the_public_page(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.counters'), [
            'counters' => [
                'gifts' => ['on' => '1', 'mode' => 'promo', 'value' => 1240,
                    'label_bn' => 'গত বছর বিতরণ', 'label_en' => 'Given last year', 'note_bn' => '২০২৫ সালের হিসাব'],
            ],
        ])->assertRedirect();

        $page = $this->get('/');
        $page->assertOk();
        $page->assertSee('গত বছর বিতরণ');
        $page->assertSee('প্রচারমূলক');
        $page->assertSee('২০২৫ সালের হিসাব');
        // The three tiles the steward did not send stay visible — one form never blanks the strip.
        $this->assertGreaterThanOrEqual(4, count(ImpactNumbers::counters()));
    }

    public function test_a_counter_can_be_switched_off(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.counters'), [
            'counters' => [
                'gifts' => ['on' => '1'],
                'given' => ['mode' => 'live'],
                'neighbours' => ['on' => '1'],
                'hubs' => ['on' => '1'],
            ],
        ])->assertRedirect();

        $keys = array_column(ImpactNumbers::counters(), 'key');
        $this->assertContains('gifts', $keys);
        $this->assertNotContains('given', $keys);
    }

    // ---------------------------------------------------------------- sections

    public function test_the_section_order_is_what_the_steward_saved(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.sections'), [
            'order' => ['hero', 'stories', 'counters', 'campaign', 'filters', 'grid', 'protocol', 'cta'],
        ])->assertRedirect();

        $this->assertSame(
            ['hero', 'stories', 'counters', 'campaign', 'filters', 'grid', 'protocol', 'cta'],
            array_column(HomeLayout::sectionState(), 'key'),
        );

        $html = $this->get('/')->getContent();
        $stories = strpos($html, 'Voices of gratitude');
        $grid = strpos($html, 'Available Free Gifts in Dhaka');
        $this->assertNotFalse($stories);
        $this->assertNotFalse($grid);
        $this->assertLessThan($grid, $stories, 'stories must now render above the gifts grid');
    }

    public function test_a_section_can_be_switched_off_but_the_hero_cannot(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.sections'), [
            'order' => array_keys(HomeLayout::SECTIONS),
            'off' => ['cta', 'hero'],       // hero is required and must be ignored
        ])->assertRedirect();

        $this->assertSame(['cta'], AdminSetting::get('home.sections_off'));
        $keys = array_column(HomeLayout::sectionState(), 'key');
        $this->assertContains('hero', $keys);
    }

    public function test_an_unknown_section_in_the_post_is_ignored_not_stored(): void
    {
        $this->actingAs($this->steward())->post(route('admin.homepage.sections'), [
            'order' => ['hero', 'evil_section', 'counters'],
        ])->assertRedirect();

        $stored = AdminSetting::get('home.sections');
        $this->assertNotContains('evil_section', $stored);
        // Anything the steward left out is appended rather than lost.
        $this->assertCount(count(HomeLayout::SECTIONS), $stored);
        $this->get('/')->assertOk();
    }

    public function test_the_page_survives_a_damaged_setting(): void
    {
        AdminSetting::put('home.sections', 'not-an-array');
        AdminSetting::put('home.sections_off', 'nonsense');
        AdminSetting::put('home.hero', '{"title_bn": 12, "photo": "../../etc/passwd"}');
        AdminSetting::put('home.counters', 'garbage');

        $page = $this->get('/');
        $page->assertOk();
        $page->assertSee('প্রতিবেশী');       // the hero still has a heading
        $this->assertNotEmpty(ImpactNumbers::counters());

        // And the editor itself still opens, rather than 500-ing on the damage.
        $this->actingAs($this->steward())->get(route('admin.homepage'))->assertOk();
    }

    // ------------------------------------------------------------------ shared

    public function test_the_home_page_and_the_impact_page_quote_the_same_numbers(): void
    {
        $home = $this->get('/')->getContent();
        $impact = $this->get('/impact')->getContent();

        $this->assertStringContainsString(\App\Support\Lang::number(ImpactNumbers::all()['members']), $home);
        $this->assertStringContainsString(\App\Support\Lang::number(ImpactNumbers::all()['members']), $impact);
    }

    public function test_the_fabricated_gift_count_is_gone_from_the_home_page(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('18,420', $html);
        $this->assertStringNotContainsString('1,240', $html, 'the seeded marketing number must not return on its own');
    }

    // ------------------------------------------------------------- no campaign

    public function test_the_page_still_renders_when_no_campaign_is_featured(): void
    {
        // Before A4 this was a 500: the campaign strip called ->icon on a null campaign.
        \App\Models\Campaign::query()->update(['is_featured' => false]);

        $page = $this->get('/');
        $page->assertOk();
        $page->assertDontSee('Urgent Winter Aid');
        $this->assertNull(HomeLayout::featuredCampaign());
        $this->actingAs($this->steward())->get(route('admin.homepage'))->assertOk();
    }
}
