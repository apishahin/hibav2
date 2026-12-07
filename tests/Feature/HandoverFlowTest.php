<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Handover;
use App\Models\HibaNotification;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\HandoverPolicy;
use App\Support\Handovers;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * ধাপ C — the half-built flow, finished.
 *
 * What is asserted here is the promise the screens make: accepting a request does not invent
 * a handover, planning creates exactly one with a real PIN, the policy actually governs what
 * a donor may choose, a gift that is not collected steps aside — and comes back when the
 * giver extends it.
 */
class HandoverFlowTest extends TestCase
{
    use RefreshDatabase;

    private Listing $listing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->listing = $this->freshListing();

        // ধাপ F: the seeded requester already has a live handover, and the default rule refuses
        // new requests while one is open. These tests are about the flow, not the limit.
        Handover::query()->whereIn('status', ['scheduled', 'in_progress'])->update(['status' => 'cancelled']);
    }

    /** A gift the donor owns, with no handover of its own yet — the demo data ships some. */
    private function freshListing(): Listing
    {
        $listing = Listing::whereDoesntHave('handover')
            ->whereDoesntHave('requests')
            ->orderBy('id')
            ->first();

        return $listing ?? Listing::create([
            'slug' => 'hb-test-'.random_int(100, 999),
            'user_id' => User::where('email', 'tanvir@hiba.org')->firstOrFail()->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'title' => 'Test sewing kit',
            'description' => 'সেলাই মেশিনের কিট, ভালো অবস্থায়।',
            'category' => 'home_kitchen',
            'condition' => 'gently_used',
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'handover_mode' => 'pickup',
            'published_at' => now(),
        ]);
    }

    private function donor(): User
    {
        return $this->listing->giver;
    }

    private function requester(): User
    {
        return User::where('email', 'member@hiba.org')->firstOrFail();
    }

    /** A pending request from $requester on the donor's own gift. */
    private function pendingRequest(?Listing $listing = null): GiftRequest
    {
        $listing ??= $this->listing;

        return GiftRequest::create([
            'listing_id' => $listing->id,
            'requester_id' => $this->requester()->id,
            'message' => 'আমার সন্তানের জন্য দরকার, ধন্যবাদ।',
            'status' => 'pending',
        ]);
    }

    private function validPlan(array $overrides = []): array
    {
        return array_merge([
            'method' => 'hub',
            'scheduled_at' => HandoverPolicy::earliest()->addHours(3)->format('Y-m-d H:i:s'),
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'micro_spot_decal' => '#04',
            'note' => 'হাবের বেঞ্চে দেখা হবে।',
        ], $overrides);
    }

    // ------------------------------------------------------------ the policy

    public function test_policy_defaults_are_the_ones_the_steward_chose(): void
    {
        $policy = HandoverPolicy::all();

        $this->assertSame(['direct', 'courier', 'hub'], $policy['methods']);
        $this->assertSame(2, $policy['min_notice_hours']);
        $this->assertSame(14, $policy['max_days_ahead']);
        $this->assertSame(30, $policy['slot_minutes']);
        $this->assertSame(7, $policy['expiry_days']);
        $this->assertTrue($policy['reschedule_allowed']);
    }

    public function test_a_donor_may_pick_any_method_but_not_a_switched_off_one(): void
    {
        $request = $this->pendingRequest();

        // All three are open by default.
        foreach (array_keys(HandoverPolicy::METHODS) as $method) {
            $this->assertTrue(HandoverPolicy::allows($method), $method.' should be allowed');
        }

        // The steward switches courier off; the same POST is now refused by name.
        AdminSetting::put('handover.methods', ['direct', 'hub']);

        $this->actingAs($this->donor())
            ->post(route('requests.plan.store', $request), $this->validPlan(['method' => 'courier']))
            ->assertSessionHasErrors('method');
    }

    public function test_slots_follow_the_window_and_are_never_in_the_past(): void
    {
        $slots = HandoverPolicy::slotsFor(now()->addDay());

        $this->assertNotEmpty($slots);
        $this->assertTrue($slots[0]->gte(HandoverPolicy::earliest()));
        $this->assertSame(0, $slots[0]->minute % HandoverPolicy::slotMinutes(),
            'a slot is never "14:07"');

        // A day that is already behind us offers nothing, and says so by being empty.
        $this->assertSame([], HandoverPolicy::slotsFor(now()->subDays(2)));

        // Today's slots start no earlier than the notice window, never at 00:00.
        foreach (HandoverPolicy::slotsFor(now()) as $slot) {
            $this->assertTrue($slot->gte(HandoverPolicy::earliest()));
        }
    }

    // ---------------------------------------------------------- the flow

    public function test_a_request_is_stored_with_the_two_windows(): void
    {
        $listing = $this->listing;
        $when = now()->addDays(2)->setTime(17, 0);

        $this->actingAs($this->requester())->post(route('listings.request', $listing), [
            'message' => 'আগামী পরশু সন্ধ্যায় নিতে পারব, ধন্যবাদ।',
            'preferred_at' => $when->format('Y-m-d H:i'),
            'handover_methods' => ['direct', 'hub'],
        ])->assertRedirect();

        $request = GiftRequest::where('listing_id', $listing->id)
            ->where('requester_id', $this->requester()->id)->firstOrFail();

        $this->assertSame('pending', $request->status);
        $this->assertSame(['direct', 'hub'], $request->handover_methods);
        $this->assertEquals($when->timestamp, $request->preferred_at->timestamp);
    }

    public function test_approving_opens_the_plan_screen_and_creates_no_handover_yet(): void
    {
        $listing = $this->listing;
        $request = $this->pendingRequest($listing);

        $this->actingAs($this->donor())
            ->post(route('requests.approve', $request))
            ->assertRedirect(route('requests.plan', $request));

        $this->assertSame('approved', $request->fresh()->status);
        $this->assertSame('requested', $listing->fresh()->claim_status);
        $this->assertNotNull($listing->fresh()->claim_deadline_at, 'a reserved gift still has a window');
        $this->assertSame(0, Handover::where('listing_id', $listing->id)->whereNotIn('status', ['cancelled'])->count(),
            'accepting is a promise, not a booking');
    }

    public function test_planning_creates_one_handover_with_a_pin_and_tells_both_sides(): void
    {
        $listing = $this->listing;
        $request = $this->pendingRequest($listing);
        $this->actingAs($this->donor())->post(route('requests.approve', $request));

        $this->actingAs($this->donor())
            ->post(route('requests.plan.store', $request), $this->validPlan())
            ->assertRedirect();

        $handover = Handover::where('listing_id', $listing->id)->firstOrFail();

        $this->assertSame('hub', $handover->method);
        $this->assertSame($this->requester()->id, $handover->recipient_id);
        $this->assertSame($this->donor()->id, $handover->donor_id);
        $this->assertSame(6, strlen($handover->verification_pin));
        $this->assertSame(64, strlen($handover->qr_auth_token), 'sha256 hex, as the column stores it');
        $this->assertNotNull($handover->deadline_at);
        $this->assertSame('scheduled', $listing->fresh()->claim_status);

        // Both neighbours were told about THIS gift — the demo data has bells of its own.
        foreach ([$this->requester()->id, $this->donor()->id] as $userId) {
            $this->assertSame(1, HibaNotification::where('user_id', $userId)
                ->where('listing_id', $listing->id)
                ->where('type', 'handover')
                ->count());
        }
    }

    public function test_planning_again_updates_the_same_handover_instead_of_minting_a_second_pin(): void
    {
        $listing = $this->listing;
        $request = $this->pendingRequest($listing);
        $this->actingAs($this->donor())->post(route('requests.approve', $request));

        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan());
        $first = Handover::where('listing_id', $listing->id)->firstOrFail();

        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan([
            'method' => 'direct',
            'note' => 'বাসার সামনে মেট্রো গেটে দেখা হবে।',
        ]));

        $this->assertSame(1, Handover::where('listing_id', $listing->id)->count());
        $this->assertSame('direct', $first->fresh()->method);
        $this->assertSame($first->verification_pin, $first->fresh()->verification_pin,
            'the pass already sent to the recipient must not change under them');
    }

    public function test_a_date_inside_the_notice_window_is_refused_with_a_sentence(): void
    {
        $request = $this->pendingRequest();
        $this->actingAs($this->donor())->post(route('requests.approve', $request));

        $this->actingAs($this->donor())
            ->post(route('requests.plan.store', $request), $this->validPlan([
                'scheduled_at' => now()->addMinutes(20)->format('Y-m-d H:i:s'),
            ]))
            ->assertSessionHasErrors('scheduled_at');

        $this->assertSame(0, Handover::where('listing_id', $request->listing_id)->count());
    }

    public function test_a_member_cannot_open_somebody_elses_plan_screen(): void
    {
        $request = $this->pendingRequest();

        $this->actingAs($this->requester())->get(route('requests.plan', $request))->assertForbidden();
        $this->actingAs($this->requester())->post(route('requests.plan.store', $request), $this->validPlan())->assertForbidden();
    }

    // ------------------------------------------------------- reschedule

    public function test_either_side_can_move_a_planned_handover_within_the_limit(): void
    {
        $request = $this->pendingRequest();
        $this->actingAs($this->donor())->post(route('requests.approve', $request));
        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan());

        $handover = Handover::where('listing_id', $this->listing->id)->firstOrFail();
        $newTime = now()->addDays(3)->setTime(11, 0);

        $this->actingAs($this->requester())
            ->post(route('handovers.reschedule.store', $handover), [
                'scheduled_at' => $newTime->format('Y-m-d H:i:s'),
                'note' => 'অফিস থেকে ফিরতে দেরি হবে।',
            ])->assertRedirect(route('handovers.pin', $handover));

        $this->assertSame(1, $handover->fresh()->reschedule_count);
        $this->assertEquals($newTime->timestamp, $handover->fresh()->scheduled_at->timestamp);
        $this->assertTrue($handover->fresh()->deadline_at->greaterThan($newTime),
            'the deadline moves with the date');
    }

    public function test_the_reschedule_limit_is_the_stewards_number(): void
    {
        AdminSetting::put('handover.max_reschedules', 1);

        $request = $this->pendingRequest();
        $this->actingAs($this->donor())->post(route('requests.approve', $request));
        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan());
        $handover = Handover::where('listing_id', $this->listing->id)->firstOrFail();

        $time = fn (int $days) => now()->addDays($days)->setTime(12, 0)->format('Y-m-d H:i:s');

        $this->actingAs($this->donor())->post(route('handovers.reschedule.store', $handover), ['scheduled_at' => $time(2)]);
        $second = $this->actingAs($this->donor())->post(route('handovers.reschedule.store', $handover), ['scheduled_at' => $time(3)]);

        $second->assertSessionHasErrors('scheduled_at');
        $this->assertSame(1, $handover->fresh()->reschedule_count);
    }

    // ---------------------------------------------------------- expiry

    public function test_an_unclaimed_gift_steps_aside_then_comes_back_when_extended(): void
    {
        $listing = Listing::where('claim_status', 'available')->firstOrFail();
        $listing->update(['claim_deadline_at' => now()->subHour()]);

        $result = Handovers::expireStale();
        $this->assertSame(1, $result['gifts']);
        $this->assertSame('expired', $listing->fresh()->claim_status);

        // 1. The giver's own button brings it back with a fresh window.
        $this->actingAs($listing->giver)
            ->post(route('listings.extend', $listing), ['days' => 14])
            ->assertRedirect();

        $fresh = $listing->fresh();
        $this->assertSame('available', $fresh->claim_status);
        $this->assertTrue($fresh->claim_deadline_at->isFuture());
        $this->assertNotNull($fresh->extended_at);
    }

    public function test_a_missed_handover_is_cancelled_and_its_gift_returns_to_the_list(): void
    {
        $request = $this->pendingRequest();
        $this->actingAs($this->donor())->post(route('requests.approve', $request));
        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan());

        $handover = Handover::where('listing_id', $this->listing->id)->firstOrFail();
        $handover->update(['deadline_at' => now()->subMinutes(5)]);

        $result = Handovers::expireStale();

        $this->assertGreaterThanOrEqual(1, $result['handovers']);
        $this->assertSame('cancelled', $handover->fresh()->status);
        $this->assertSame('available', $handover->listing->fresh()->claim_status,
            'the gift is re-offered, not deleted');
        $this->assertTrue($handover->listing->fresh()->claim_deadline_at->isFuture());
    }

    public function test_a_gift_may_not_be_hidden_while_a_handover_is_live(): void
    {
        $request = $this->pendingRequest();
        $this->actingAs($this->donor())->post(route('requests.approve', $request));
        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan());

        $listing = Listing::findOrFail($request->listing_id);
        $this->assertSame('scheduled', $listing->claim_status);

        $this->actingAs($this->donor())
            ->post(route('listings.hide', $listing))
            ->assertSessionHasErrors('listing');
    }

    public function test_the_expiry_command_reports_what_it_did(): void
    {
        $this->listing->update(['claim_deadline_at' => now()->subDay()]);

        $this->artisan('hiba:expire-stale')->assertExitCode(0);
        $this->assertSame('expired', $this->listing->fresh()->claim_status);

        // Running it again finds nothing left to do — the state is the guard.
        $due = Listing::whereIn('claim_status', ['available', 'requested'])
            ->whereNotNull('claim_deadline_at')->where('claim_deadline_at', '<', now())->count();
        $this->assertSame(0, $due);
    }

    public function test_the_reminder_is_sent_once_for_a_handover_due_tomorrow(): void
    {
        $request = $this->pendingRequest();
        $this->actingAs($this->donor())->post(route('requests.approve', $request));
        $this->actingAs($this->donor())->post(route('requests.plan.store', $request), $this->validPlan([
            'scheduled_at' => now()->addHours(10)->format('Y-m-d H:i:s'),
        ]));

        // One reminder per live handover — the demo fixtures carry some of their own, so the
        // count is compared, not hard-coded.
        $before = Handover::where('status', 'scheduled')->whereNull('reminded_at')->count();
        $this->assertGreaterThanOrEqual(1, $before);

        $this->assertSame($before, Handovers::remindDue());
        $this->assertSame(0, Handovers::remindDue(), 'a second run must not nag again');
    }

    public function test_the_steward_can_switch_a_method_off_and_on_from_the_form(): void
    {
        $this->actingAs(User::where('email', 'steward@hiba.org')->firstOrFail())
            ->post(route('admin.settings.save'), [
                'platform_name' => 'Hiba',
                'support_email' => 'hello@hiba.org',
                'hub_name' => 'Dhaka City',
                'handover_ttl' => 48,
                'methods' => ['direct', 'hub'],
                'default_method' => 'direct',
                'min_notice_hours' => 4,
                'max_days_ahead' => 10,
                'slot_minutes' => 20,
                'expiry_days' => 5,
                'max_reschedules' => 2,
                'date_required' => 1,
                'reschedule_allowed' => 1,
            ])->assertRedirect();

        $this->assertSame(['direct', 'hub'], HandoverPolicy::methods());
        $this->assertSame('direct', HandoverPolicy::defaultMethod());
        $this->assertSame(4, HandoverPolicy::minNoticeHours());
        $this->assertSame(20, HandoverPolicy::slotMinutes());
        $this->assertSame(5, HandoverPolicy::expiryDays());
        $this->assertFalse(HandoverPolicy::allows('courier'));
    }
}
