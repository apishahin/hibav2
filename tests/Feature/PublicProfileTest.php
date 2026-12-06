<?php

namespace Tests\Feature;

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\HandoverPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ G — the public ledger of a giver, and the journey page rebuilt for a wide screen.
 *
 * Two promises: pressing a neighbour's name anywhere shows what that neighbour has actually
 * given (and nothing private), and the journey screen stays readable at 1440px as well as 390px.
 */
class PublicProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $giver;
    private User $visitor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->giver = User::where('email', 'tanvir@hiba.org')->firstOrFail();
        $this->visitor = User::where('email', 'member@hiba.org')->firstOrFail();
    }

    private function gift(array $overrides = []): Listing
    {
        return Listing::create(array_merge([
            'slug' => 'hb-g-'.random_int(10000, 99999),
            'user_id' => $this->giver->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'title' => 'ধাপ G উপহার',
            'description' => 'পাবলিক দানের খাতা পরীক্ষার উপহার।',
            'category' => 'books_study',
            'condition' => 'gently_used',
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'handover_mode' => 'pickup',
            'published_at' => now(),
        ], $overrides));
    }

    public function test_a_neighbours_page_shows_the_gifts_they_have_given(): void
    {
        $mine = $this->gift(['title' => 'আমার দেওয়া প্রথম বই']);
        $this->gift(['title' => 'আমার দেওয়া দ্বিতীয় বই']);

        $html = $this->actingAs($this->visitor)
            ->get(route('neighbours.show', $this->giver))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString($this->giver->name, $html);
        $this->assertStringContainsString('আমার দেওয়া প্রথম বই', $html);
        $this->assertStringContainsString('আমার দেওয়া দ্বিতীয় বই', $html);
        $this->assertStringContainsString('যা যা তিনি দিয়েছেন', $html);
        $this->assertStringContainsString(route('listings.show', $mine), $html);
    }

    public function test_the_page_opens_without_logging_in_at_all(): void
    {
        $this->gift(['title' => 'লগআউট করা অতিথিও দেখতে পাবেন']);

        // No actingAs: this is the whole promise of ধাপ G — a neighbour, not a member.
        $this->assertGuest();
        $this->get(route('neighbours.show', $this->giver))
            ->assertOk()
            ->assertSee('লগআউট করা অতিথিও দেখতে পাবেন', false);
    }

    public function test_a_draft_gift_is_not_published_on_the_public_page(): void
    {
        $this->gift(['title' => 'খসড়া উপহার', 'published_at' => null]);

        $html = $this->actingAs($this->visitor)->get(route('neighbours.show', $this->giver))->assertOk()->getContent();

        $this->assertStringNotContainsString('খসড়া উপহার', $html);
    }

    public function test_the_public_page_never_prints_private_contact_details(): void
    {
        $this->giver->forceFill(['phone' => '01719998877'])->save();
        $this->gift();

        $html = $this->actingAs($this->visitor)->get(route('neighbours.show', $this->giver->fresh()))->assertOk()->getContent();

        $this->assertStringNotContainsString('01719998877', $html, 'the phone number must never leak');
        $this->assertStringContainsString('যা কখনো দেখা যায় না', $html, 'and the page says so');
    }

    public function test_gratitude_received_is_shown_with_its_author(): void
    {
        $listing = $this->gift();
        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $this->giver->id,
            'recipient_id' => $this->visitor->id,
            'safe_hub_id' => $listing->safe_hub_id,
            'method' => 'hub',
            'micro_spot_decal' => '#04',
            'scheduled_at' => HandoverPolicy::earliest()->addHours(3),
            'verification_pin' => '112233',
            'qr_auth_token' => str_repeat('e', 64),
            'status' => 'verified',
        ]);

        GratitudeNote::create([
            'handover_id' => $handover->id,
            'author_id' => $this->visitor->id,
            'recipient_id' => $this->giver->id,
            'note_text' => 'অসংখ্য ধন্যবাদ, বইগুলো আমার বাচ্চার কাজে লেগেছে।',
            'is_public' => true,
        ]);

        $html = $this->actingAs($this->visitor)->get(route('neighbours.show', $this->giver))->assertOk()->getContent();

        $this->assertStringContainsString('বইগুলো আমার বাচ্চার কাজে লেগেছে', $html);
        $this->assertStringContainsString($this->visitor->name, $html);
    }

    public function test_the_gift_card_and_the_gift_page_link_to_that_page(): void
    {
        $this->gift();

        $grid = $this->actingAs($this->visitor)->get(route('listings.index'))->assertOk()->getContent();
        $this->assertStringContainsString(route('neighbours.show', $this->giver), $grid);
    }

    // ------------------------------------------------------------- the journey

    public function test_the_journey_page_works_on_a_wide_screen_and_a_phone(): void
    {
        $listing = $this->gift();
        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $this->giver->id,
            'recipient_id' => $this->visitor->id,
            'safe_hub_id' => $listing->safe_hub_id,
            'method' => 'hub',
            'micro_spot_decal' => '#04',
            'scheduled_at' => HandoverPolicy::earliest()->addHours(3),
            'verification_pin' => '445566',
            'qr_auth_token' => str_repeat('f', 64),
            'status' => 'scheduled',
        ]);

        // The recipient never sees the donor's digits — they see six dots instead.
        $html = $this->actingAs($this->visitor)->get(route('handovers.journey', $handover))->assertOk()->getContent();
        $this->assertStringNotContainsString('4 4 5 5 6 6', $html);
        $this->assertStringContainsString('• • • • • •', $html);

        // The donor does.
        $html = $this->actingAs($this->giver)->get(route('handovers.journey', $handover))->assertOk()->getContent();
        $this->assertStringContainsString('4 4 5 5 6 6', $html);

        // The layout is responsive by construction: a two-column grid that collapses to one.
        $this->assertStringContainsString('lg:col-span-2', $html);
        $this->assertStringContainsString('lg:sticky', $html);
        // Seven stages with their real copy, and the parties' names as links to their pages.
        $this->assertSame(7, substr_count($html, 'class="stage-card'));
        $this->assertStringContainsString(route('neighbours.show', $this->giver), $html);
        // The donor sees their own six digits; nothing invented, nothing hidden.
        $this->assertStringContainsString('4 4 5 5 6 6', $html);
    }

    public function test_a_stranger_cannot_open_someone_elses_journey(): void
    {
        $listing = $this->gift();
        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $this->giver->id,
            'recipient_id' => $this->visitor->id,
            'safe_hub_id' => $listing->safe_hub_id,
            'method' => 'hub',
            'micro_spot_decal' => '#04',
            'scheduled_at' => HandoverPolicy::earliest()->addHours(3),
            'verification_pin' => '998877',
            'qr_auth_token' => str_repeat('g', 64),
            'status' => 'scheduled',
        ]);

        $stranger = User::where('email', 'nusrat@hiba.org')->firstOrFail();
        if (in_array($stranger->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true)) {
            $stranger = User::where('email', 'steward@hiba.org')->firstOrFail();
        }

        $this->actingAs($stranger)->get(route('handovers.journey', $handover))->assertForbidden();
    }
}
