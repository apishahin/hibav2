<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\RequestLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * ধাপ F — one rule about how many gifts one member may ask for, applied on every path.
 *
 * The promises asserted here are the ones the steward makes in the settings card: a daily number,
 * an exact-date number, a multi-day window, a weekday that repeats, a civic-tier override, a
 * "give one before you take one" condition, and the rule that a confirmed handover closes the
 * door only while it is `scheduled|in_progress`.
 */
class RequestLimitTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->member = User::where('email', 'member@hiba.org')->firstOrFail();

        // The demo data ships this member with a live handover on the winter quilt. Each test
        // below builds exactly the state it is about, so the seeded one is stood down first —
        // otherwise every test would be answering the "open handover" question instead.
        Handover::query()
            ->where(fn ($q) => $q->where('recipient_id', $this->member->id)->orWhere('donor_id', $this->member->id))
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->update(['status' => 'cancelled']);
    }

    /** A fresh gift somebody else owns, available to request. */
    private function gift(array $overrides = []): Listing
    {
        $donor = User::where('email', 'tanvir@hiba.org')->firstOrFail();

        return Listing::create(array_merge([
            'slug' => 'hb-f-'.random_int(10000, 99999),
            'user_id' => $donor->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'title' => 'ধাপ F পরীক্ষার উপহার',
            'description' => 'সীমা পরীক্ষা করার জন্য রাখা উপহার।',
            'category' => 'home_kitchen',
            'condition' => 'gently_used',
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'handover_mode' => 'pickup',
            'published_at' => now(),
        ], $overrides));
    }

    /** A past request, dated in Dhaka time so "today" means the member's today. */
    private function pastRequest(int $daysAgo = 0, string $status = 'pending', ?int $listingId = null): GiftRequest
    {
        $request = GiftRequest::create([
            'listing_id' => $listingId ?? $this->gift()->id,
            'requester_id' => $this->member->id,
            'message' => 'আগের একটি আবেদন, সীমা গোনার জন্য।',
            'status' => $status,
        ]);

        $request->forceFill(['created_at' => now()->subDays($daysAgo), 'updated_at' => now()])->save();

        return $request->fresh();
    }

    private function setLimit(array $values): void
    {
        foreach ($values as $key => $value) {
            AdminSetting::put('requests.'.$key, $value);
        }
        // AdminSetting::remembered() caches; a steward's save flushes it through the request cycle.
        Cache::flush();
    }

    // ------------------------------------------------------------- the daily rule

    public function test_a_member_may_ask_until_the_daily_number_is_used_up(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 2, 'block_while_handover_open' => false]);

        $this->actingAs($this->member)
            ->post(route('listings.request', $this->gift()), ['message' => 'প্রথম আবেদন — বইগুলো দরকার।'])
            ->assertRedirect();

        $this->actingAs($this->member)
            ->post(route('listings.request', $this->gift()), ['message' => 'দ্বিতীয় আবেদন — কম্বল দরকার।'])
            ->assertRedirect();

        $third = $this->actingAs($this->member)
            ->post(route('listings.request', $this->gift()), ['message' => 'তৃতীয় আবেদন — সীমা শেষ হওয়ার কথা।'])
            ->assertSessionHasErrors('message');

        $this->assertStringContainsString('সীমা 2টি', session('errors')->first('message'));
        $this->assertNotNull($third);
        $this->assertSame(2, GiftRequest::where('requester_id', $this->member->id)->count());
    }

    public function test_a_blocked_check_comes_back_with_a_bangla_reason(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 1, 'block_while_handover_open' => false]);
        $this->pastRequest();

        $verdict = RequestLimit::check($this->member);

        $this->assertFalse($verdict['allowed']);
        $this->assertSame('limit', $verdict['reason']);
        $this->assertStringContainsString('সীমা 1টি', $verdict['message']);
    }

    public function test_turning_the_limit_off_lets_everyone_ask_again(): void
    {
        $this->setLimit(['limit_enabled' => false, 'mode' => 'daily', 'daily_max' => 1, 'block_while_handover_open' => false]);
        $this->pastRequest();
        $this->pastRequest();

        $this->assertTrue(RequestLimit::check($this->member)['allowed']);
    }

    // -------------------------------------------------------- date-shaped rules

    public function test_an_exact_date_rule_wins_over_the_daily_number(): void
    {
        $today = Carbon::today('Asia/Dhaka');
        $this->setLimit([
            'limit_enabled' => true,
            'mode' => 'both',
            'daily_max' => 5,
            'date_limits' => [$today->toDateString() => 1],
            'block_while_handover_open' => false,
        ]);

        $this->pastRequest();

        $verdict = RequestLimit::check($this->member);
        $this->assertFalse($verdict['allowed'], 'today is capped at one, not five');
        $this->assertSame(1, $verdict['limit']);
    }

    public function test_a_multi_day_window_counts_as_one_allowance(): void
    {
        $today = Carbon::today('Asia/Dhaka');
        $this->setLimit([
            'limit_enabled' => true,
            'mode' => 'both',
            'daily_max' => 9,
            'window_limits' => [[
                'from' => $today->copy()->subDays(2)->toDateString(),
                'to' => $today->copy()->addDays(2)->toDateString(),
                'max' => 1,
            ]],
            'block_while_handover_open' => false,
        ]);

        // Yesterday's request is inside the window, so today is already used up.
        $this->pastRequest(daysAgo: 1);

        $verdict = RequestLimit::check($this->member);
        $this->assertFalse($verdict['allowed']);
        $this->assertSame(1, $verdict['limit']);
        $this->assertStringContainsString('সময়ে', $verdict['message'], 'the window, not “today”, is named');
    }

    public function test_a_weekday_rule_repeats_every_week(): void
    {
        $this->setLimit([
            'limit_enabled' => true,
            'mode' => 'both',
            'daily_max' => 5,
            'weekday_limits' => [(int) Carbon::today('Asia/Dhaka')->dayOfWeek => 0],
            'block_while_handover_open' => false,
        ]);

        $verdict = RequestLimit::check($this->member);
        $this->assertFalse($verdict['allowed']);
        $this->assertSame('closed', $verdict['reason']);
        $this->assertStringContainsString('বন্ধ', $verdict['message']);
    }

    public function test_a_civic_tier_keeps_its_own_ceiling(): void
    {
        $this->setLimit([
            'limit_enabled' => true,
            'mode' => 'daily',
            'daily_max' => 1,
            'tier_limits' => ['Gold' => 6],
            'block_while_handover_open' => false,
        ]);
        $this->member->forceFill(['civic_tier' => 'Gold'])->save();

        $this->pastRequest();
        $this->pastRequest();

        $verdict = RequestLimit::check($this->member->fresh());
        $this->assertTrue($verdict['allowed'], 'a Gold member has six, not one');
        $this->assertSame(6, $verdict['limit']);
        $this->assertSame(4, $verdict['remaining']);
    }

    // ------------------------------------------------- the confirmed-handover rule

    public function test_a_live_handover_closes_the_door_until_it_finishes(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 5, 'block_while_handover_open' => true]);

        $handover = Handover::create([
            'listing_id' => $this->gift()->id,
            'donor_id' => User::where('email', 'tanvir@hiba.org')->firstOrFail()->id,
            'recipient_id' => $this->member->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'method' => 'hub',
            'micro_spot_decal' => '#04',
            'scheduled_at' => now()->addDay(),
            'verification_pin' => '123456',
            'qr_auth_token' => str_repeat('c', 64),
            'status' => 'scheduled',
        ]);

        $blocked = RequestLimit::check($this->member->fresh());
        $this->assertFalse($blocked['allowed']);
        $this->assertSame('open_handover', $blocked['reason']);
        $this->assertStringContainsString('সম্পন্ন বা বাতিল হওয়ার আগে', $blocked['message']);

        // Once it is verified, the door opens again.
        $handover->update(['status' => 'verified']);
        $this->assertTrue(RequestLimit::check($this->member->fresh())['allowed']);
    }

    public function test_a_cancelled_handover_does_not_hold_the_door_shut(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 5, 'block_while_handover_open' => true]);

        Handover::create([
            'listing_id' => $this->gift()->id,
            'donor_id' => User::where('email', 'tanvir@hiba.org')->firstOrFail()->id,
            'recipient_id' => $this->member->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'method' => 'hub',
            'micro_spot_decal' => '#04',
            'scheduled_at' => now()->addDay(),
            'verification_pin' => '654321',
            'qr_auth_token' => str_repeat('d', 64),
            'status' => 'cancelled',
        ]);

        $this->assertTrue(RequestLimit::check($this->member->fresh())['allowed']);
    }

    // --------------------------------------------------------- what is counted

    public function test_withdrawn_and_declined_requests_are_not_counted(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 1, 'block_while_handover_open' => false]);

        $this->pastRequest(status: 'withdrawn');
        $this->pastRequest(status: 'declined');

        $verdict = RequestLimit::check($this->member);
        $this->assertTrue($verdict['allowed']);
        $this->assertSame(0, $verdict['used']);
    }

    public function test_the_steward_can_choose_what_counts(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 1, 'count_status' => 'pending', 'block_while_handover_open' => false]);

        $this->pastRequest(status: 'approved');
        $this->assertTrue(RequestLimit::check($this->member)['allowed'], 'approved is not counted in “pending only”');

        $this->pastRequest(status: 'pending');
        $this->assertFalse(RequestLimit::check($this->member)['allowed']);
    }

    // ------------------------------------------------------------- give to get

    public function test_give_to_get_needs_a_gift_before_the_next_request(): void
    {
        $this->setLimit([
            'limit_enabled' => true,
            'mode' => 'daily',
            'daily_max' => 9,
            'give_to_get' => true,
            'given_ratio' => 1,
            'block_while_handover_open' => false,
        ]);

        // A brand-new member who has given nothing: the demo member already owns gifts, so this
        // promise is about somebody starting from zero.
        $newcomer = User::create([
            'name' => 'নতুন প্রতিবেশী',
            'email' => 'newcomer-'.random_int(1000, 9999).'@hiba.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $verdict = RequestLimit::check($newcomer);
        $this->assertFalse($verdict['allowed']);
        $this->assertSame('give_to_get', $verdict['reason']);
        $this->assertStringContainsString('আগে একটি উপহার দিতে হবে', $verdict['message']);

        // Giving one gift buys exactly one request.
        Listing::create([
            'slug' => 'hb-f-give-'.random_int(1000, 9999),
            'user_id' => $newcomer->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'title' => 'নিজের দেওয়া উপহার',
            'description' => 'দান-শর্ত পরীক্ষার জন্য।',
            'category' => 'books_study',
            'condition' => 'gently_used',
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'handover_mode' => 'pickup',
            'published_at' => now(),
        ]);

        $this->assertTrue(RequestLimit::check($newcomer->fresh())['allowed']);

        GiftRequest::create([
            'listing_id' => $this->gift()->id,
            'requester_id' => $newcomer->id,
            'message' => 'প্রথম অনুরোধ — একটি উপহার দেওয়ার পরে।',
            'status' => 'pending',
        ]);

        $second = RequestLimit::check($newcomer->fresh());
        $this->assertFalse($second['allowed'], 'one gift pays for one request');
        $this->assertSame('give_to_get', $second['reason']);
    }

    // ------------------------------------------------------------------ paths

    public function test_the_one_tap_claim_path_obeys_the_same_rule(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 1, 'block_while_handover_open' => false]);
        $this->pastRequest();

        $gift = $this->gift();

        $this->actingAs($this->member)
            ->post(route('claims.store', $gift))
            ->assertRedirect(route('claims.show', $gift))
            ->assertSessionHasErrors('claim');

        $this->assertSame(1, GiftRequest::where('requester_id', $this->member->id)->count());
    }

    public function test_asking_again_for_the_same_gift_is_not_a_second_request(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 1, 'block_while_handover_open' => false]);

        $gift = $this->gift();

        $this->actingAs($this->member)->post(route('listings.request', $gift), ['message' => 'প্রথম বার — দয়া করে।']);
        $this->actingAs($this->member)->post(route('listings.request', $gift), ['message' => 'দ্বিতীয় বার — নোট বদলালাম।'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame(1, GiftRequest::where('requester_id', $this->member->id)->where('listing_id', $gift->id)->count());
    }

    public function test_the_gift_page_keeps_a_normal_button_and_explains_on_press(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 1, 'block_while_handover_open' => false]);
        $gift = $this->gift();
        GiftRequest::create([
            'listing_id' => $this->gift()->id,
            'requester_id' => $this->member->id,
            'message' => 'সীমা শেষ করার জন্য একটি আবেদন।',
            'status' => 'pending',
        ]);

        $html = $this->actingAs($this->member)->get(route('listings.show', $gift))->assertOk()->getContent();

        // F3 (আপনার নির্দেশ): the page must not announce the limit up front — the button looks
        // like a normal request button, and only carries the marker the dialog listens for.
        $this->assertStringNotContainsString('এখন আবেদন করা যাবে না', $html);
        $this->assertStringContainsString('মর্যাদাপূর্ণ আবেদন করুন', $html);
        $this->assertStringContainsString('data-limited="1"', $html);
        // The dialog itself is on the page, with the real reason in it.
        $this->assertStringContainsString('id="limitModal"', $html);
        $this->assertStringContainsString('সীমা 1টি', $html);
    }

    public function test_a_member_with_allowance_left_gets_no_blocking_marker(): void
    {
        $this->setLimit(['limit_enabled' => true, 'mode' => 'daily', 'daily_max' => 3, 'block_while_handover_open' => false]);

        $html = $this->actingAs($this->member)->get(route('listings.show', $this->gift()))->assertOk()->getContent();

        $this->assertStringContainsString('data-limited="0"', $html);
    }

    public function test_the_members_own_desk_shows_the_allowance_and_a_way_to_give_first(): void
    {
        $this->setLimit([
            'limit_enabled' => true,
            'mode' => 'daily',
            'daily_max' => 1,
            'give_to_get' => true,
            'given_ratio' => 1,
            'block_while_handover_open' => false,
        ]);

        // A new neighbour who has asked once and given nothing: the desk says so and offers the
        // gift form. (The demo member already owns gifts, so they are not the right witness.)
        $newcomer = User::create([
            'name' => 'ডেস্ক পরীক্ষার প্রতিবেশী',
            'email' => 'desk-'.random_int(1000, 9999).'@hiba.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        GiftRequest::create([
            'listing_id' => $this->gift()->id,
            'requester_id' => $newcomer->id,
            'message' => 'ডেস্কে সীমা দেখানোর জন্য একটি আবেদন।',
            'status' => 'pending',
        ]);

        $html = $this->actingAs($newcomer->fresh())->get(route('requests.index'))->assertOk()->getContent();

        $this->assertStringContainsString('আজ আর কতটি আবেদন', $html, 'the counter card exists');
        $this->assertStringContainsString('আগে একটি উপহার দিতে হবে', $html, 'the reason is printed');
        $this->assertStringContainsString(route('listings.create'), $html, 'and the way out is a link');
    }
}
