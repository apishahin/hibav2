<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\HandoverPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * "বাঁচানো জিনিস" (kg diverted) — the number the user pointed at and asked "how does this
 * actually work?". It used to have two sources and they disagreed: the gift row's own
 * `item_weight_kg`, and a per-member counter `users.waste_diverted_kg` that the seeder filled
 * with 19.5 kg of history. This file pins down what is true now and fails if a page prints a
 * weight the ledger cannot back up.
 */
class DivertedWeightTest extends TestCase
{
    use RefreshDatabase;

    private User $giver;
    private User $receiver;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->giver = User::where('email', 'tanvir@hiba.org')->firstOrFail();
        $this->receiver = User::where('email', 'member@hiba.org')->firstOrFail();

        // Each test starts from a clean slate for this member, so the seeder's own gifts
        // do not blur the arithmetic being checked.
        Listing::where('user_id', $this->giver->id)->delete();
        $this->giver->forceFill(['waste_diverted_kg' => 0])->save();
    }

    private function gift(float $weight, array $overrides = []): Listing
    {
        return Listing::create(array_merge([
            'slug' => 'hb-w-'.random_int(1000, 99999),
            'user_id' => $this->giver->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'title' => 'ওজনের পরীক্ষা',
            'description' => 'বাঁচানো জিনিসের হিসাব পরীক্ষা।',
            'category' => 'books_study',
            'condition' => 'gently_used',
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'item_weight_kg' => $weight,
            'handover_mode' => 'pickup',
            'published_at' => now(),
        ], $overrides));
    }

    private function handover(Listing $listing, string $pin): Handover
    {
        return Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $listing->user_id,
            'recipient_id' => $this->receiver->id,
            'safe_hub_id' => $listing->safe_hub_id,
            'method' => 'hub',
            'micro_spot_decal' => '#04',
            'scheduled_at' => HandoverPolicy::earliest()->addHours(3),
            'verification_pin' => $pin,
            'qr_auth_token' => str_repeat('a', 64),
            'status' => 'scheduled',
        ]);
    }

    public function test_the_figure_is_the_sum_of_the_gifts_the_page_lists(): void
    {
        $this->gift(4.0);
        $this->gift(2.5);

        $html = $this->get(route('neighbours.show', $this->giver))->assertOk()->getContent();

        // 4.0 + 2.5, added up from the gift rows — not a stored counter.
        $this->assertStringContainsString('6.5 kg', $html);
    }

    public function test_a_completed_handover_does_not_count_the_gift_twice(): void
    {
        $listing = $this->gift(3.0);

        $before = $this->get(route('neighbours.show', $this->giver))->assertOk()->getContent();
        $this->assertStringContainsString('3 kg', $before);

        $handover = $this->handover($listing, '432109');
        $this->assertTrue($handover->verifyWithPin('432109'));

        $after = $this->get(route('neighbours.show', $this->giver->fresh()))->assertOk()->getContent();
        $this->assertStringContainsString('3 kg', $after, 'the same gift, now handed over');
        $this->assertStringNotContainsString('6 kg', $after, 'never counted twice');
    }

    public function test_the_public_page_and_the_members_own_profile_use_the_same_figure(): void
    {
        $this->gift(7.5);

        // ধাপ L removed the ৳ "wealth preserved" estimate from the member's own profile — it was
        // kilograms × ৳2500 and read like money the member had received. Both pages now print
        // the same honest number: the weight of the gifts on the ledger.
        $public = $this->get(route('neighbours.show', $this->giver))->assertOk()->getContent();
        $own = $this->actingAs($this->giver)->get(route('profile.show'))->assertOk()->getContent();

        $this->assertStringContainsString('7.5 kg', $public);
        $this->assertStringContainsString('৭.৫ kg', $own, 'the same weight, in Bangla numerals');
        $this->assertStringNotContainsString('৳18,750', $own, 'the estimate is gone, not renamed');
    }
}
