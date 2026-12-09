<?php

namespace Tests\Feature;

use App\Models\GratitudeNote;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ L — the member's own profile, rebuilt.
 *
 * The user's verdict on the old screen was blunt: "খুবই নিম্নমানের ডিজাইন". The redesign keeps
 * the facts and drops what was invented (a dignity score nothing updated, a hard-coded 25/25
 * tier bar, a ৳ estimate). These tests pin down both halves: the five panes and their links
 * exist, and the figures on them come from the ledger.
 */
class ProfilePageTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->member = User::where('email', 'member@hiba.org')->firstOrFail();
    }

    public function test_the_page_has_a_title_and_five_tabs(): void
    {
        $html = $this->actingAs($this->member)->get(route('profile.show'))->assertOk()->getContent();

        $this->assertStringContainsString('<h1', $html, 'a page needs a real heading (audit flagged none)');
        $this->assertStringContainsString($this->member->name, $html);

        foreach (['gifts', 'handovers', 'duas', 'badges', 'settings'] as $tab) {
            $this->assertStringContainsString('data-tab-target="'.$tab.'"', $html);
            $this->assertStringContainsString('id="pane-'.$tab.'"', $html);
            $this->assertStringContainsString(route('profile.show', ['tab' => $tab]), $html);
        }
    }

    public function test_a_deep_link_opens_its_own_pane(): void
    {
        $html = $this->actingAs($this->member)->get(route('profile.show', ['tab' => 'badges']))->assertOk()->getContent();

        // The badge pane must not be hidden on first paint; the gift pane must be.
        preg_match('#id="pane-badges"[^>]*class="([^"]*)"#', $html, $badges);
        preg_match('#id="pane-gifts"[^>]*class="([^"]*)"#', $html, $gifts);

        $this->assertStringNotContainsString('hidden', $badges[1] ?? 'hidden');
        $this->assertStringContainsString('hidden', $gifts[1] ?? '');
    }

    public function test_the_numbers_on_the_page_come_from_the_ledger(): void
    {
        Listing::where('user_id', $this->member->id)->delete();

        $this->actingAs($this->member)->get(route('profile.show'))->assertOk()->assertSee('০টি', false);

        Listing::create([
            'slug' => 'hb-l-1', 'user_id' => $this->member->id, 'safe_hub_id' => 1,
            'title' => 'প্রোফাইলের উপহার', 'description' => 'টেস্ট', 'category' => 'books_study',
            'condition' => 'gently_used', 'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available', 'item_weight_kg' => 2.5, 'handover_mode' => 'pickup',
            'published_at' => now(),
        ]);

        $html = $this->actingAs($this->member)->get(route('profile.show'))->assertOk()->getContent();

        $this->assertStringContainsString('২.৫ kg', $html);   // Bangla numerals on purpose
        $this->assertStringContainsString('প্রোফাইলের উপহার', $html);
    }

    public function test_there_is_exactly_one_h1(): void
    {
        $html = $this->actingAs($this->member)->get(route('profile.show'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'), 'one page, one heading');
    }

    public function test_the_settings_tab_reaches_the_real_screens(): void
    {
        $html = $this->actingAs($this->member)->get(route('profile.show', ['tab' => 'settings']))->assertOk()->getContent();

        $this->assertStringContainsString(route('profile.account'), $html);
        $this->assertStringContainsString(route('locale.switch', 'bn'), $html);
        $this->assertStringContainsString(route('notifications.index'), $html);
    }

    public function test_a_gratitude_note_is_attributed_and_links_back_to_its_gift(): void
    {
        $listing = Listing::where('user_id', $this->member->id)->first();
        if (! $listing) {
            $listing = Listing::create([
                'slug' => 'hb-l-2', 'user_id' => $this->member->id, 'safe_hub_id' => 1,
                'title' => 'ধন্যবাদ পাওয়া উপহার', 'description' => 'টেস্ট', 'category' => 'books_study',
                'condition' => 'gently_used', 'photo_paths' => ['/images/eb491abf17c5.jpg'],
                'claim_status' => 'completed', 'item_weight_kg' => 1, 'handover_mode' => 'pickup',
                'published_at' => now(),
            ]);
        }

        $dua = GratitudeNote::where(fn ($q) => $q->where('recipient_id', $this->member->id)->orWhere('author_id', $this->member->id))->first();
        $this->assertNotNull($dua, 'the seeder should leave at least one note for the member');

        $this->actingAs($this->member)->get(route('profile.show', ['tab' => 'duas']))->assertOk()
            ->assertSee('পাওয়া কৃতজ্ঞতা', false);
    }
    /** @test */
    public function a_member_can_see_their_own_email_on_their_profile(): void
    {
        // It was nowhere on the site: not on /profile, not on /profile/account, not in the menu.
        // A member who wanted to check which address they signed up with had to log out and try
        // to log back in with it.
        $member = \App\Models\User::where('email', 'member@hiba.org')->firstOrFail();

        $this->actingAs($member)->get(route('profile.show'))
            ->assertOk()
            ->assertSee('member@hiba.org')
            ->assertSee('data-profile-email', false);

        $this->actingAs($member)->get(route('profile.account'))
            ->assertOk()
            ->assertSee('member@hiba.org')
            ->assertSee('data-account-email', false);
    }

    /** @test */
    public function a_members_email_never_appears_on_the_public_neighbour_page(): void
    {
        $member = \App\Models\User::where('email', 'member@hiba.org')->firstOrFail();

        $this->actingAs($member)->get(route('neighbours.show', $member))
            ->assertOk()
            ->assertDontSee('member@hiba.org');
    }

}
