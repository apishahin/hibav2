<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ N — the contract the Flutter app speaks.
 *
 * These tests exist because the app is a second front door to the same house. Every rule the
 * website enforces — a suspended account is refused, a stranger cannot edit someone else's gift,
 * a read-only token cannot write, the request limit still counts — has to hold when the request
 * arrives as JSON instead of a form post. A test per rule, not a test per route.
 *
 * The legacy partner API is asserted here too, in the same file, because the whole point of the
 * version prefix was that adding `/api/v1` leaves `/api/*` exactly as it was.
 */
class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    private User $member;

    private User $other;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->member = User::where('email', 'member@hiba.org')->firstOrFail();
        $this->other = User::where('email', 'tanvir@hiba.org')->firstOrFail();
    }

    /** Sign in the way the app does, and return the bearer token. */
    private function signIn(?User $user = null, array $abilities = ['member:read', 'member:write']): string
    {
        $user ??= $this->member;

        return $user->createToken('পরীক্ষার ফোন · Flutter', $abilities, now()->addDays(30))->plainTextToken;
    }

    private function as(string $token): array
    {
        return ['Authorization' => 'Bearer '.$token, 'Accept' => 'application/json'];
    }

    /**
     * A real second request. The test container resolves the Sanctum guard once and keeps it,
     * so after a token row is deleted the next call would still see the old user; on a phone the
     * next call is a new request with an empty guard. Forgetting it here is what makes the test
     * describe the phone instead of the harness.
     */
    private function freshRequest(): void
    {
        $this->app['auth']->forgetGuards();
    }

    // ---------------------------------------------------------------- the shape

    public function test_a_guest_can_browse_the_feed_without_a_token(): void
    {
        $this->getJson('/api/v1/gifts')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'slug', 'title', 'category_label', 'image_url', 'giver']],
                'meta' => ['page', 'per_page', 'total', 'pages', 'has_more'],
            ]);
    }

    public function test_the_feed_honours_the_same_filters_as_the_website(): void
    {
        $filtered = $this->getJson('/api/v1/gifts?category=winter_warmth')->assertOk()->json('data');

        $this->assertNotEmpty($filtered);
        foreach ($filtered as $gift) {
            $this->assertSame('winter_warmth', $gift['category']);
        }

        // A search that cannot match returns an empty page, not an error.
        $this->getJson('/api/v1/gifts?search=zzzz-no-such-gift')
            ->assertOk()
            ->assertJsonPath('meta.total', 0);
    }

    public function test_a_gift_photo_is_an_absolute_url_because_the_app_has_no_page_to_resolve_it_against(): void
    {
        $first = $this->getJson('/api/v1/gifts')->assertOk()->json('data.0');

        $this->assertStringStartsWith('http', $first['image_url']);
    }

    public function test_a_gift_opens_by_slug_and_by_id(): void
    {
        $listing = Listing::whereNotNull('published_at')->firstOrFail();

        foreach ([$listing->id, $listing->slug] as $key) {
            $this->getJson('/api/v1/gifts/'.$key)
                ->assertOk()
                ->assertJsonPath('data.id', $listing->id)
                ->assertJsonStructure(['data' => ['description', 'hub', 'claim_status'], 'meta' => ['can_request']]);
        }

        $this->getJson('/api/v1/gifts/no-such-gift')
            ->assertStatus(404)
            ->assertJsonPath('error.code', 'not_found');
    }

    public function test_an_unpublished_gift_stays_hidden_from_a_stranger_and_opens_for_its_owner(): void
    {
        $listing = Listing::whereNotNull('published_at')->firstOrFail();
        $listing->update(['published_at' => null]);

        $this->getJson('/api/v1/gifts/'.$listing->id)
            ->assertStatus(404)
            ->assertJsonPath('error.code', 'not_found');

        // ধাপ I's rule, kept: the owner may see their own gift that is not public yet.
        $this->freshRequest();
        $owner = User::whereKey($listing->user_id)->firstOrFail();
        $this->getJson('/api/v1/gifts/'.$listing->id, $this->as($this->signIn($owner)))
            ->assertOk()
            ->assertJsonPath('data.id', $listing->id);
    }

    // ---------------------------------------------------------------- signing in

    public function test_login_returns_a_token_that_can_be_used_at_once(): void
    {
        $token = $this->postJson('/api/v1/auth/login', [
            'email' => 'member@hiba.org',
            'password' => 'password',
        ], ['X-Device-Name' => 'স্যামসাং A54 · Flutter'])
            ->assertOk()
            ->assertJsonPath('data.user.email', 'member@hiba.org')
            ->assertJsonStructure(['data' => ['token', 'token_id', 'abilities', 'expires_at', 'user']])
            ->json('data.token');

        $this->getJson('/api/v1/me', $this->as($token))
            ->assertOk()
            ->assertJsonPath('data.user.id', $this->member->id);
    }

    public function test_the_device_name_is_kept_so_a_member_can_see_which_phone_it_was(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'member@hiba.org',
            'password' => 'password',
        ], ['X-Device-Name' => 'স্যামসাং A54 · Flutter'])->assertOk();

        $this->assertSame('স্যামসাং A54 · Flutter', $this->member->tokens()->latest('id')->value('name'));
    }

    public function test_a_wrong_password_does_not_say_whether_the_address_exists(): void
    {
        $unknown = $this->postJson('/api/v1/auth/login', [
            'email' => 'nobody@example.com', 'password' => 'whatever',
        ])->assertStatus(422)->json('error');

        $wrong = $this->postJson('/api/v1/auth/login', [
            'email' => 'member@hiba.org', 'password' => 'whatever',
        ])->assertStatus(422)->json('error');

        // Same code, same sentence: an attacker learns nothing from the difference.
        $this->assertSame($unknown['code'], $wrong['code']);
        $this->assertSame($unknown['message'], $wrong['message']);
    }

    public function test_a_suspended_member_cannot_sign_in(): void
    {
        $this->member->forceFill(['suspended_at' => now()])->save();

        $this->postJson('/api/v1/auth/login', [
            'email' => 'member@hiba.org', 'password' => 'password',
        ])->assertStatus(403)->assertJsonPath('error.code', 'account_suspended');
    }

    public function test_logging_out_ends_only_that_device(): void
    {
        $phone = $this->signIn();
        $tablet = $this->signIn();

        $this->postJson('/api/v1/auth/logout', [], $this->as($phone))->assertOk();

        $this->freshRequest();
        $this->getJson('/api/v1/me', $this->as($phone))->assertStatus(401);
        $this->getJson('/api/v1/me', $this->as($tablet))->assertOk();
    }

    public function test_a_request_without_a_token_gets_the_one_error_shape(): void
    {
        $this->getJson('/api/v1/me')
            ->assertStatus(401)
            ->assertJsonPath('error.code', 'unauthenticated')
            ->assertJsonStructure(['error' => ['code', 'message']]);
    }

    /**
     * Stage O rewrote bootstrap/app.php from a pre-N copy and the /api/* error envelope went with
     * it. Nothing failed loudly on the website — the envelope only shows itself to the app, so
     * three of these tests went red and "the tests are just old" is the easy conclusion. They were
     * not old: the app was getting HTML error pages instead of `{error: {code, message}}`.
     *
     * This test names the wiring, not just the result, so the next writer who replaces
     * bootstrap/app.php wholesale is told what they dropped.
     */
    public function test_the_api_error_envelope_is_wired_up(): void
    {
        $this->assertTrue(
            class_exists(\App\Exceptions\ApiExceptionRenderer::class),
            'the renderer itself must exist'
        );

        $this->assertStringContainsString(
            'ApiExceptionRenderer',
            file_get_contents(base_path('bootstrap/app.php')),
            'bootstrap/app.php must still hand /api/* errors to ApiExceptionRenderer — '
            .'replacing that file with an older copy silently turns API errors into HTML pages'
        );
    }

    public function test_the_app_follows_the_language_it_asks_for(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'member@hiba.org', 'password' => 'password',
        ], ['Accept-Language' => 'en'])->assertOk();

        $this->assertSame('en', $this->member->fresh()->locale);
    }

    /** ধাপ F counts live handovers; a test that wants the happy path starts with none. */
    private function clearLiveHandoversFor(User $user): void
    {
        \App\Models\Handover::where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->whereIn('status', ['pending', 'confirmed', 'scheduled', 'in_progress'])
            ->update(['status' => 'cancelled']);
    }

    /** A handover row as the app itself creates one, with every column the table requires. */
    private function makeHandover(Listing $listing, User $donor, User $recipient): \App\Models\Handover
    {
        // `scheduled` is what RequestLimit reads as "a live handover"; `confirmed` is not one of
        // the two statuses it counts, so a test that means "open" has to say `scheduled`.
        return \App\Models\Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'safe_hub_id' => $listing->safe_hub_id,
            'status' => 'scheduled',
            'scheduled_at' => now()->addDay(),
            'verification_pin' => '1234',
            'qr_auth_token' => hash('sha256', $listing->id.now()->timestamp),
        ]);
    }

    // ---------------------------------------------------------------- writing

    public function test_a_member_can_publish_a_gift_from_the_app(): void
    {
        $token = $this->signIn();
        $hub = \App\Models\SafeHub::firstOrFail();

        $id = $this->postJson('/api/v1/gifts', [
            'title' => 'শীতের চাদর',
            'description' => 'দুই বছরের পুরনো, তবে খুব যত্নে রাখা।',
            'category' => 'winter_warmth',
            'condition' => 'gently-used',
            'handover_mode' => 'pickup',
            'safe_hub_id' => $hub->id,
            'consent' => '1',
        ], $this->as($token))->assertStatus(201)->json('data.id');

        $listing = Listing::findOrFail($id);
        $this->assertSame($this->member->id, $listing->user_id);
        // The web stores "gently_used"; the form posts "gently-used". The app must not create a
        // row the website cannot read.
        $this->assertSame('gently_used', $listing->condition);
        $this->assertNotNull($listing->published_at);
    }

    public function test_a_gift_without_the_consent_is_refused(): void
    {
        $this->postJson('/api/v1/gifts', [
            'title' => 'চাদর',
            'description' => 'একটি দান করার ইচ্ছা।',
            'category' => 'winter_warmth',
            'condition' => 'new',
            'handover_mode' => 'pickup',
            'safe_hub_id' => \App\Models\SafeHub::value('id'),
        ], $this->as($this->signIn()))
            ->assertStatus(422)
            ->assertJsonPath('error.code', 'validation_failed')
            ->assertJsonPath('error.fields.consent', fn ($m) => is_string($m));
    }

    public function test_a_giver_can_edit_their_own_gift_and_nobody_else_can(): void
    {
        $listing = Listing::where('user_id', $this->member->id)->firstOrFail();

        $this->patchJson('/api/v1/gifts/'.$listing->id, ['title' => 'নতুন নাম'], $this->as($this->signIn()))
            ->assertOk()
            ->assertJsonPath('data.title', 'নতুন নাম');

        $this->freshRequest();
        $this->patchJson('/api/v1/gifts/'.$listing->id, ['title' => 'চুরি'], $this->as($this->signIn($this->other)))
            ->assertStatus(403)
            ->assertJsonPath('error.code', 'forbidden');

        $this->assertSame('নতুন নাম', $listing->fresh()->title);
    }

    public function test_a_read_only_token_can_read_but_cannot_write(): void
    {
        $token = $this->signIn(null, ['member:read']);

        $this->getJson('/api/v1/me', $this->as($token))->assertOk();

        $this->postJson('/api/v1/gifts', [
            'title' => 'x', 'description' => 'y', 'category' => 'winter_warmth',
            'condition' => 'new', 'handover_mode' => 'pickup',
            'safe_hub_id' => \App\Models\SafeHub::value('id'), 'consent' => '1',
        ], $this->as($token))->assertStatus(403)->assertJsonPath('error.code', 'insufficient_scope');
    }

    public function test_a_member_can_ask_for_a_gift_and_the_same_rules_apply(): void
    {
        // The seeded member already has a confirmed handover, and ধাপ F refuses a new request
        // while one is live — that rule has its own test below. Here it is cleared so the happy
        // path can be seen at all.
        $this->clearLiveHandoversFor($this->member);

        $listing = Listing::where('user_id', '!=', $this->member->id)
            ->where('claim_status', 'available')
            ->whereNotNull('published_at')
            ->firstOrFail();

        $this->postJson('/api/v1/gifts/'.$listing->id.'/requests', [
            'message' => 'আমার মায়ের জন্য একটি কম্বল দরকার, ধন্যবাদ।',
        ], $this->as($this->signIn()))
            ->assertStatus(201)
            ->assertJsonPath('data.listing_id', $listing->id);

        $this->assertDatabaseHas('requests', [
            'listing_id' => $listing->id,
            'requester_id' => $this->member->id,
            'status' => 'pending',
        ]);
    }

    public function test_a_member_cannot_ask_for_their_own_gift_through_the_app(): void
    {
        $own = Listing::where('user_id', $this->member->id)->firstOrFail();

        $this->postJson('/api/v1/gifts/'.$own->id.'/requests', [
            'message' => 'নিজের উপহারের জন্য অনুরোধ।',
        ], $this->as($this->signIn()))
            ->assertStatus(422)
            ->assertJsonPath('error.code', 'own_gift');
    }

    public function test_the_request_limit_refuses_the_app_exactly_as_it_refuses_the_web(): void
    {
        // ধাপ F: a confirmed handover means no new request until it is finished or cancelled.
        $mine = Listing::where('user_id', $this->member->id)->firstOrFail();
        $theirs = Listing::where('user_id', '!=', $this->member->id)
            ->where('claim_status', 'available')->whereNotNull('published_at')->firstOrFail();

        $this->clearLiveHandoversFor($this->member);
        $this->makeHandover($mine, $this->member, $this->other);

        $this->postJson('/api/v1/gifts/'.$theirs->id.'/requests', [
            'message' => 'আরেকটি উপহারের জন্য অনুরোধ করছি।',
        ], $this->as($this->signIn()))
            ->assertStatus(429)
            ->assertJsonPath('error.code', 'request_limit');
    }

    // ---------------------------------------------------------------- the lists

    public function test_the_members_own_lists_all_answer(): void
    {
        $token = $this->signIn();

        foreach (['/api/v1/gifts-mine', '/api/v1/requests', '/api/v1/handovers', '/api/v1/conversations'] as $path) {
            $this->getJson($path, $this->as($token))
                ->assertOk()
                ->assertJsonStructure(['data', 'meta' => ['page', 'per_page', 'total', 'pages', 'has_more']]);
        }
    }

    public function test_a_conversation_that_is_not_yours_does_not_exist(): void
    {
        $token = $this->signIn($this->other);

        $this->getJson('/api/v1/conversations/999999', $this->as($token))
            ->assertStatus(404)
            ->assertJsonPath('error.code', 'not_found');
    }

    public function test_the_handover_pin_is_never_sent_to_a_phone(): void
    {
        $handover = \App\Models\Handover::first()
            ?? $this->makeHandover(Listing::firstOrFail(), $this->member, $this->other);

        $rows = $this->getJson('/api/v1/handovers', $this->as($this->signIn($handover->donor)))
            ->assertOk()
            ->json('data');

        foreach ($rows as $row) {
            $this->assertArrayNotHasKey('verification_pin', $row);
            $this->assertArrayNotHasKey('qr_auth_token', $row);
        }
    }

    // ---------------------------------------------------------------- the old door

    public function test_the_partner_api_is_untouched_by_the_app_api(): void
    {
        [$plain] = ApiToken::issue('পরীক্ষার পার্টনার', ['gifts:read'], null, now()->addDay());

        // Its own shape: {count, items}. Not the app's {data, meta}.
        $this->getJson('/api/gifts', $this->as($plain))
            ->assertOk()
            ->assertJsonStructure(['count', 'items']);

        // Its own scope enforcement, its own error text.
        $this->getJson('/api/hubs', $this->as($plain))
            ->assertStatus(403)
            ->assertJsonPath('error', 'insufficient_scope');

        // And still no token, still its own 401 wording.
        $this->getJson('/api/gifts')->assertStatus(401)->assertJsonPath('error', 'missing_token');
    }
}
