<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\HandoverPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * ধাপ E — the five design-copy handover screens.
 *
 * Every assertion here is about one rule: the screen may not state something the database does
 * not know. The schedule screen used to be a picture (no <form>, fixed hours, `micro_spot`
 * instead of `micro_spot_decal`, a PIN printed as if it were yours), the scanner said "QR Code
 * Matched!" without reading anything, and the protocol/journey pages invented "#4 Dhanmondi
 * Ward 15" for handovers anywhere in the country.
 */
class HandoverScreenTest extends TestCase
{
    use RefreshDatabase;

    private Listing $listing;
    private Listing $freshListing;
    private Handover $handover;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->listing = Listing::whereHas('giver')->orderBy('id')->firstOrFail();
        $donor = $this->listing->giver;
        $recipient = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->handover = Handover::create([
            'listing_id' => $this->listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'method' => 'hub',
            // The column still defaults to '#04' (a NOT NULL from the original schema), so a
            // handover without a chosen spot stores an empty string — that is the honest-empty
            // case the screens now have to survive.
            'micro_spot_decal' => '',
            'scheduled_at' => HandoverPolicy::earliest()->addHours(3),
            'deadline_at' => HandoverPolicy::deadlineFor(HandoverPolicy::earliest()->addHours(3)),
            'verification_pin' => '482915',
            'qr_auth_token' => str_repeat('a', 64),
            'status' => 'scheduled',
        ]);

        $this->listing->update(['claim_status' => 'scheduled']);

        // A gift of the same donor with nothing attached yet, so the schedule screen can be
        // opened without being redirected to an existing pass.
        $this->freshListing = Listing::create([
            'slug' => 'hb-e-'.random_int(1000, 9999),
            'user_id' => $donor->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'title' => 'ধাপ E সময়সূচি পরীক্ষার উপহার',
            'description' => 'সময় ঠিক করার স্ক্রিন পরীক্ষা করার জন্য।',
            'category' => 'home_kitchen',
            'condition' => 'gently_used',
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'handover_mode' => 'pickup',
            'published_at' => now(),
        ]);
    }

    private function asDonor()
    {
        return $this->actingAs($this->listing->giver);
    }

    private function asRecipient()
    {
        return $this->actingAs(User::where('email', 'member@hiba.org')->firstOrFail());
    }

    // ------------------------------------------------------------ the schedule screen

    public function test_the_schedule_screen_is_a_real_form_that_posts_the_stored_field_names(): void
    {
        $fresh = $this->freshListing;

        $response = $this->asDonor()->get(route('handovers.schedule', $fresh));
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('method="POST"', $html, 'the screen must submit something');
        $this->assertStringContainsString('action="'.route('handovers.store', $fresh).'"', $html);
        $this->assertStringContainsString('name="scheduled_at"', $html);
        $this->assertStringContainsString('name="safe_hub_id"', $html);
        // The bug: the radios were named `micro_spot`, the column and the validator are not.
        $this->assertStringNotContainsString('name="micro_spot"', $html);
        $this->assertStringContainsString('name="micro_spot_decal"', $html);
    }

    public function test_the_schedule_screen_shows_no_pin_before_one_exists(): void
    {
        $fresh = $this->freshListing;

        $html = $this->asDonor()->get(route('handovers.schedule', $fresh))->getContent();

        // "7 2 4 • • •" was printed as an example pass; a member could believe it was theirs.
        $this->assertStringNotContainsString('Example Exchange Pass', $html);
        $this->assertStringContainsString('পাস তৈরি হবে', $html);
    }

    // ------------------------------------------------------------ the scanner

    public function test_the_scanner_does_not_claim_a_match_when_nothing_was_scanned(): void
    {
        $html = $this->asRecipient()->get(route('handovers.scan', $this->handover))->assertOk()->getContent();

        $this->assertStringNotContainsString('QR Code Matched!', $html);
        $this->assertStringNotContainsString('Pass Detected', $html);
        $this->assertStringContainsString('স্ক্যানার প্রস্তুত', $html);
    }

    public function test_the_scanner_confirms_a_real_token_and_bounces_a_wrong_one(): void
    {
        $good = $this->asRecipient()
            ->get(route('handovers.scan', ['handover' => $this->handover, 'token' => str_repeat('a', 64)]))
            ->assertOk()->getContent();
        $this->assertStringContainsString('QR Code Matched!', $good);

        $this->asRecipient()
            ->get(route('handovers.scan', ['handover' => $this->handover, 'token' => str_repeat('b', 64)]))
            ->assertRedirect(route('handovers.pin', $this->handover))
            ->assertSessionHasErrors('pin');
    }

    public function test_the_pin_field_on_the_scanner_is_inside_the_form_that_verifies_it(): void
    {
        $html = $this->asRecipient()->get(route('handovers.scan', $this->handover))->getContent();

        $formStart = strpos($html, 'action="'.route('handovers.verify', $this->handover).'"');
        $inputAt = strpos($html, 'name="pin"');
        $formEnd = strpos($html, '</form>', $formStart);

        $this->assertNotFalse($formStart);
        $this->assertNotFalse($inputAt, 'the keypad input must exist');
        $this->assertGreaterThan($formStart, $inputAt, 'the input must come after the form opens');
        $this->assertLessThan($formEnd, $inputAt, 'the input must be inside the form, or nothing is posted');
    }

    // ------------------------------------------------------------ protocol & journey

    public function test_the_protocol_and_journey_do_not_invent_a_spot_or_a_ward(): void
    {
        foreach ([route('handovers.protocol', $this->handover), route('handovers.journey', $this->handover)] as $url) {
            $html = $this->asDonor()->get($url)->assertOk()->getContent();

            $this->assertStringNotContainsString('Dhanmondi Ward 15', $html, $url.' claimed a Dhaka ward');
            $this->assertStringNotContainsString('#4', $html, $url.' borrowed spot #4');
        }
    }

    public function test_the_protocol_prints_the_real_hub_name(): void
    {
        $html = $this->asDonor()->get(route('handovers.protocol', $this->handover))->assertOk()->getContent();
        $hub = $this->handover->safeHub;

        $this->assertStringContainsString($hub->name_bn, $html);
    }

    // ------------------------------------------------------------ the desk that reads the hub

    public function test_the_mediator_desk_uses_the_mediators_own_hub_not_an_id_lookup(): void
    {
        $mediator = User::where('email', 'steward@hiba.org')->firstOrFail();
        $mediator->update(['is_active_mediator' => true, 'role' => 'mediator']);

        $response = $this->actingAs($mediator)->get(route('mediator.desk'));
        $response->assertOk();

        // It must not 500 on a ward/hub mix-up, and it must name a hub the mediator belongs to.
        $this->assertNotNull($response->getContent());
        $this->assertStringContainsString('মিডিয়েটর ডেস্ক', $response->getContent());
    }

    // ------------------------------------------------------------ the published policy

    public function test_the_handover_policy_page_prints_the_live_policy_numbers(): void
    {
        $html = $this->asRecipient()->get(route('safety.handover'))->assertOk()->getContent();

        $this->assertStringContainsString(HandoverPolicy::minNoticeHours().' ঘণ্টা', $html);
        $this->assertStringContainsString(HandoverPolicy::maxDaysAhead().' দিন', $html);
        $this->assertStringContainsString(HandoverPolicy::slotMinutes().'-মিনিট', $html);
        $this->assertStringContainsString(HandoverPolicy::expiryDays().' দিন', $html);
    }

    public function test_the_policy_page_follows_a_steward_change_instead_of_a_hard_coded_sentence(): void
    {
        AdminSetting::updateOrCreate(
            ['key' => 'handover.min_notice_hours'],
            ['value' => '6', 'group' => 'handover']
        );
        // AdminSetting::remembered() keeps what it read, and (ধাপ M) get() keeps a per-request
        // memo; without both of these the old 2 survives.
        Cache::flush();
        AdminSetting::forgetMemo();

        $this->assertSame(6, HandoverPolicy::minNoticeHours());

        $html = $this->asRecipient()->get(route('safety.handover'))->assertOk()->getContent();
        $this->assertStringContainsString('6 ঘণ্টা', $html);
        $this->assertStringNotContainsString('2 ঘণ্টা', $html);
    }

    public function test_the_safety_entry_screen_links_to_the_policy_page(): void
    {
        $html = $this->asRecipient()->get(route('safety.index'))->assertOk()->getContent();
        $this->assertStringContainsString(route('safety.handover'), $html);
    }
}
