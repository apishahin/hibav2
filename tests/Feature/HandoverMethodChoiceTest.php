<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\HibaNotification;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\User;
use App\Support\HandoverPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A3 — the donor offers several ways; the recipient picks one.
 *
 * The rule this step exists for: until the recipient chooses, there is no single method, and the
 * app must never invent one. Every test below is a version of that sentence.
 */
class HandoverMethodChoiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    /** A live arrangement with the offers given, and nobody having chosen yet. */
    private function arrangement(array $offers = ['hub', 'direct', 'courier'], ?string $settled = null): Handover
    {
        $donor = $this->user('tanvir@hiba.org');
        $recipient = $this->user('member@hiba.org');

        $listing = Listing::where('user_id', $donor->id)->first()
            ?? Listing::firstOrFail();

        GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $recipient->id],
            ['message' => 'এই জিনিসটা আমার সত্যিই দরকার।', 'status' => 'approved'],
        );

        return Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'method' => $settled,
            'handover_methods' => $offers,
            'safe_hub_id' => $listing->safe_hub_id ?? \App\Models\SafeHub::first()?->id,
            'scheduled_at' => now()->addHours(5),
            'deadline_at' => now()->addDays(3),
            'status' => 'scheduled',
            'verification_pin' => '123456',
            'qr_auth_token' => hash('sha256', 'fixture-'.$listing->id.now()->timestamp),
        ]);
    }

    // ------------------------------------------------------------ the donor's side

    public function test_the_donor_can_offer_several_methods(): void
    {
        $donor = $this->user('tanvir@hiba.org');
        $recipient = $this->user('member@hiba.org');
        $listing = Listing::where('user_id', $donor->id)->firstOrFail();

        $giftRequest = GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $recipient->id],
            ['message' => 'দয়া করে এই জিনিসটা আমাকে দিন।', 'status' => 'approved'],
        );

        $hub = $listing->safe_hub_id ?? \App\Models\SafeHub::firstOrFail()->id;

        $this->actingAs($donor)->post(route('requests.plan.store', $giftRequest),
            [
                'methods' => ['hub', 'courier'],
                'scheduled_at' => now()->addHours(6)->format('Y-m-d H:i'),
                'safe_hub_id' => $hub,
            ])->assertRedirect();

        $handover = Handover::where('listing_id', $listing->id)->latest('id')->firstOrFail();

        $this->assertEqualsCanonicalizing(['hub', 'courier'], $handover->offers());
        $this->assertNull($handover->chosenMethod(), 'the donor offering two cannot also pick one');
    }

    public function test_one_offer_is_settled_immediately_because_there_is_nothing_to_ask(): void
    {
        $donor = $this->user('tanvir@hiba.org');
        $recipient = $this->user('member@hiba.org');
        $listing = Listing::where('user_id', $donor->id)->firstOrFail();

        $giftRequest = GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $recipient->id],
            ['message' => 'দয়া করে এই জিনিসটা আমাকে দিন।', 'status' => 'approved'],
        );

        $this->actingAs($donor)->post(route('requests.plan.store', $giftRequest), [
            'methods' => ['direct'],
            'scheduled_at' => now()->addHours(6)->format('Y-m-d H:i'),
            'note' => 'মেট্রো গেট ২',
        ])->assertRedirect();

        $handover = Handover::where('listing_id', $listing->id)->latest('id')->firstOrFail();

        $this->assertSame('direct', $handover->chosenMethod(), 'one offer needs no ceremony');
        $this->assertTrue($handover->hasChosenMethod());
    }

    public function test_the_old_single_method_still_works(): void
    {
        // The API and any cached form post `method`, not `methods[]`. Breaking that quietly
        // would be worse than reading both shapes.
        $donor = $this->user('tanvir@hiba.org');
        $recipient = $this->user('member@hiba.org');
        $listing = Listing::where('user_id', $donor->id)->firstOrFail();

        $giftRequest = GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $recipient->id],
            ['message' => 'দয়া করে এই জিনিসটা আমাকে দিন।', 'status' => 'approved'],
        );

        $this->actingAs($donor)->post(route('requests.plan.store', $giftRequest), [
            'method' => 'courier',
            'scheduled_at' => now()->addHours(6)->format('Y-m-d H:i'),
        ])->assertRedirect();

        $this->assertSame('courier', Handover::where('listing_id', $listing->id)->latest('id')->firstOrFail()->chosenMethod());
    }

    public function test_a_method_the_steward_switched_off_cannot_be_offered(): void
    {
        \App\Models\AdminSetting::put('handover.methods', ['hub']);

        $donor = $this->user('tanvir@hiba.org');
        $recipient = $this->user('member@hiba.org');
        $listing = Listing::where('user_id', $donor->id)->firstOrFail();

        $giftRequest = GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $recipient->id],
            ['message' => 'দয়া করে এই জিনিসটা আমাকে দিন।', 'status' => 'approved'],
        );

        $before = Handover::where('listing_id', $listing->id)->count();

        $response = $this->actingAs($donor)->post(route('requests.plan.store', $giftRequest), [
            'methods' => ['hub', 'courier'],
            'scheduled_at' => now()->addHours(6)->format('Y-m-d H:i'),
            'safe_hub_id' => \App\Models\SafeHub::firstOrFail()->id,
        ]);

        $response->assertSessionHasErrors();

        // The sentence a person reads must name the rule, not "methods.1 is invalid".
        $messages = collect(session('errors')->getBag('default')->all())->join(' ');
        $this->assertStringContainsString('বন্ধ রেখেছেন', $messages);
        $this->assertStringNotContainsString('must be one of', $messages, 'no raw Laravel phrasing');

        $this->assertSame(
            $before,
            Handover::where('listing_id', $listing->id)->count(),
            'a refused plan writes nothing at all'
        );
    }

    // ------------------------------------------------------------ the recipient's side

    public function test_the_recipient_sees_the_offers_and_no_invented_place(): void
    {
        $handover = $this->arrangement();

        $html = $this->actingAs($this->user('member@hiba.org'))
            ->get(route('handovers.method', $handover))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('সরাসরি হস্তান্তর', $html);
        $this->assertStringContainsString('কুরিয়ার', $html);
        $this->assertStringContainsString('নিকটস্থ সেফ হাব', $html);
        $this->assertStringContainsString(
            \App\Support\Lang::number(3).'টি পথ খোলা',
            $html,
            'the count is shown, not implied'
        );
    }

    public function test_the_recipient_choosing_settles_the_method(): void
    {
        $handover = $this->arrangement();

        $this->actingAs($this->user('member@hiba.org'))
            ->post(route('handovers.method.store', $handover), ['method' => 'courier'])
            ->assertRedirect(route('handovers.pin', $handover));

        $handover->refresh();

        $this->assertSame('courier', $handover->chosenMethod());
        $this->assertNotNull($handover->method_chosen_at, 'when it was settled is a fact worth keeping');
        $this->assertTrue($handover->hasChosenMethod());
    }

    public function test_both_sides_are_told_once_the_method_is_chosen(): void
    {
        $handover = $this->arrangement();

        $this->actingAs($this->user('member@hiba.org'))
            ->post(route('handovers.method.store', $handover), ['method' => 'hub']);

        foreach ([$handover->donor_id, $handover->recipient_id] as $userId) {
            $this->assertTrue(
                HibaNotification::where('user_id', $userId)
                    ->where('title', 'হস্তান্তরের মাধ্যম ঠিক হয়েছে')
                    ->exists(),
                'both neighbours hear about the same decision'
            );
        }
    }

    public function test_the_donor_cannot_answer_for_the_recipient(): void
    {
        $handover = $this->arrangement();

        $this->actingAs($this->user('tanvir@hiba.org'))
            ->post(route('handovers.method.store', $handover), ['method' => 'hub'])
            ->assertForbidden();

        $this->assertNull($handover->fresh()->chosenMethod());
    }

    public function test_a_method_outside_the_offer_is_refused_even_by_the_recipient(): void
    {
        $handover = $this->arrangement(['hub', 'courier']);   // no direct

        $this->actingAs($this->user('member@hiba.org'))
            ->post(route('handovers.method.store', $handover), ['method' => 'direct'])
            ->assertSessionHasErrors('method');

        $this->assertNull($handover->fresh()->chosenMethod(), 'a crafted request is not a choice');
    }

    public function test_the_recipient_cannot_choose_twice(): void
    {
        $handover = $this->arrangement(['hub', 'courier'], settled: 'hub');

        $this->actingAs($this->user('member@hiba.org'))
            ->post(route('handovers.method.store', $handover), ['method' => 'courier'])
            ->assertForbidden();

        $this->assertSame('hub', $handover->fresh()->chosenMethod());
    }

    public function test_a_stranger_cannot_see_or_answer_the_choice(): void
    {
        $handover = $this->arrangement();

        $this->actingAs($this->user('nusrat@hiba.org'))
            ->get(route('handovers.method', $handover))
            ->assertForbidden();
    }

    // ------------------------------------------------------------ what the rest of the app says

    public function test_the_pass_screen_offers_the_choice_instead_of_guessing_a_hub(): void
    {
        $handover = $this->arrangement();

        $html = $this->actingAs($this->user('member@hiba.org'))
            ->get(route('handovers.pin', $handover))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('মাধ্যম এখনো বেছে নেওয়া হয়নি', $html);
        $this->assertStringContainsString('খোলা রেখেছেন', $html);
        $this->assertStringContainsString(route('handovers.method', $handover), $html);
    }

    public function test_the_api_reports_no_method_until_one_is_chosen(): void
    {
        $handover = $this->arrangement();
        $recipient = $this->user('member@hiba.org');

        $rows = $this->actingAs($recipient)->getJson('/api/v1/handovers')->assertOk()->json('data');

        $row = collect($rows)->firstWhere('id', $handover->id);

        $this->assertNotNull($row, 'the recipient sees their own arrangement');
        $this->assertNull($row['method'], 'no method is settled yet');
        $this->assertEqualsCanonicalizing(['hub', 'direct', 'courier'], $row['methods']);
        $this->assertTrue($row['awaiting_method_choice']);
    }

    public function test_a_row_from_before_this_step_still_reads_as_one_offer(): void
    {
        // Every handover written before A3 has `method` and no `handover_methods`. Those rows must
        // keep behaving exactly as they did: one offer, already settled.
        $handover = $this->arrangement(['hub'], 'hub');
        $handover->update(['handover_methods' => null]);

        $fresh = $handover->fresh();

        $this->assertSame(['hub'], $fresh->offers());
        $this->assertSame('hub', $fresh->chosenMethod());
        $this->assertFalse($fresh->recipientCanChoose($fresh->recipient_id), 'nothing left to choose');
    }

    // ------------------------------------------------------------ migration safety

    /**
     * The first attempt at the migration used `->nullable()->change()` on SQLite, which rebuilds
     * the table from the ORM's idea of it — and step C's columns were not in that idea. This test
     * is the guard: run the migration chain on a bare database and assert the columns step C added
     * are still there afterwards.
     */
    public function test_the_migration_keeps_the_columns_the_earlier_steps_added(): void
    {
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('handovers');

        foreach (['method', 'note', 'deadline_at', 'reschedule_count', 'reminded_at', 'handover_methods', 'method_chosen_at'] as $column) {
            $this->assertContains($column, $columns, "the handovers table lost `{$column}`");
        }
    }

    /**
     * And the column itself: in the schema `method` must accept NULL. On SQLite that can only be
     * true if the rebuild was done deliberately — which is exactly what this step replaced.
     */
    public function test_the_method_column_accepts_no_choice_yet(): void
    {
        $handover = $this->arrangement();

        $this->assertDatabaseHas('handovers', ['id' => $handover->id, 'method' => null]);

        // SQLite's own view of the column, not the ORM's: if NOT NULL came back, the row above
        // could never have been written and this asserts the real engine agrees.
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'sqlite') {
            $info = collect(\Illuminate\Support\Facades\DB::select('PRAGMA table_info("handovers")'))
                ->firstWhere('name', 'method');

            $this->assertSame(0, (int) $info->notnull, 'handovers.method is still NOT NULL in the schema');
        }
    }
}
