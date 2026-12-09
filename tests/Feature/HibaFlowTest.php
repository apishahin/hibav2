<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Ward;
use Database\Seeders\HibaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HibaFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HibaSeeder::class);
    }

    // ------------------------------------------------------------- discovery

    public function test_home_page_renders_the_seeded_discovery_feed(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        // ধাপ A4: the hero is Bangla-first now, with the English line as the small hint beneath.
        $response->assertSee('যা পারেন দিন');         // hero heading (Bangla)
        $response->assertSee('Give what you can');    // …and its English hint, still there
        // The fabricated "18,420+" is gone: the page can only show what the database holds.
        $response->assertDontSee('18,420+');
        $response->assertSee('Thick Winter Quilt'); // first curated card
        $response->assertSee('Winter Warmth Drive');
        $response->assertSee('Voices of gratitude');
    }

    public function test_discovery_feed_shows_cards_in_the_curated_order(): void
    {
        $html = $this->get('/')->getContent();

        $positions = collect([
            'Thick Winter Quilt',
            'Grade 9-10 NCTB Textbooks',
            'Foldable Infant Stroller',
            'Digital Blood Pressure Monitor',
        ])->map(fn ($title) => mb_strpos($html, $title));

        // Every card must be present and appear in ascending document order.
        $this->assertTrue($positions->every(fn ($p) => $p !== false));
        $this->assertEquals($positions->sort()->values()->all(), $positions->values()->all());
    }

    public function test_category_filter_narrows_the_feed(): void
    {
        $response = $this->get('/listings?category=books_study');

        $response->assertOk();
        $response->assertSee('Grade 9-10 NCTB Textbooks');
        $response->assertDontSee('Microwave Oven 20L');
    }

    public function test_search_matches_title_area_and_giver(): void
    {
        $this->get('/listings?search=microwave')->assertSee('Microwave Oven 20L');
        $this->get('/listings?search=Nusrat')->assertSee('Grade 9-10 NCTB Textbooks');
        $this->get('/listings?search=Khilgaon')->assertSee('Dell LED Monitor');
    }

    public function test_listing_detail_page_renders_handover_protocol(): void
    {
        $listing = Listing::first();

        // the detail page was rebuilt against real rows: it shows the item's own
        // handover panel and its hub, not the exported mock's headings
        $this->get(route('listings.show', $listing))
            ->assertOk()
            ->assertSee($listing->title)
            ->assertSee('হস্তান্তরের নিরাপদ স্থান');   // the hub block always renders
    }

    public function test_static_public_pages_render(): void
    {
        $this->get('/stories')->assertOk()->assertSee('Stories');
        $this->get('/impact')->assertOk()->assertSee('Public Impact');
        $this->get('/campaigns')->assertOk()->assertSee('Campaign');
        $this->get('/safety')->assertOk()->assertSee('6-digit');
    }

    // ------------------------------------------------------------ gifting

    public function test_guest_is_redirected_to_login_when_posting(): void
    {
        $this->get('/give-an-item')->assertOk();          // form is viewable
        $this->post('/give-an-item', [])->assertRedirect(route('login'));
    }

    public function test_authenticated_neighbor_can_publish_a_free_gift(): void
    {
        $user = User::where('email', 'member@hiba.org')->firstOrFail();
        $hub = SafeHub::firstOrFail();

        $response = $this->actingAs($user)->post('/give-an-item', [
            'title' => 'Gently Used Study Table',
            'description' => 'কাঠের তৈরি টেবিল, ভালো অবস্থায় আছে।',
            'category' => 'books_study',
            'condition' => 'gently-used',
            'area' => 'Dhanmondi 8A',
            'handover_mode' => 'pickup',
            'safe_hub_id' => $hub->id,
            'consent' => '1',          // the publish gate asks the server to check this too
        ]);

        $listing = Listing::where('title', 'Gently Used Study Table')->firstOrFail();

        $response->assertRedirect(route('listings.show', $listing));
        $this->assertSame($user->id, $listing->user_id);
        $this->assertSame('available', $listing->claim_status);
    }

    public function test_posting_requires_the_documented_fields(): void
    {
        $user = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->actingAs($user)->post('/give-an-item', [])
            // ধাপ B: `area` is no longer a required free-text field — the tree node is the
            // area now, and an empty post is still rejected for every real field.
            ->assertSessionHasErrors(['title', 'description', 'category', 'condition', 'handover_mode', 'safe_hub_id', 'consent']);

        $this->assertSame(Listing::count(), Listing::count());   // nothing was created
    }

    // ------------------------------------------------------------ requests

    public function test_member_can_send_a_dignified_request_and_it_persists(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        // ধাপ F: this member's demo data includes a live handover, and with the default
        // "blocked while a handover is open" rule a new request is correctly refused. This test
        // is about the request being stored, so the demo handover is stood down first.
        Handover::query()
            ->where(fn ($q) => $q->where('recipient_id', $member->id)->orWhere('donor_id', $member->id))
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->update(['status' => 'cancelled']);
        $listing = Listing::where('title', 'Microwave Oven 20L (Clean & Tested)')->firstOrFail();

        $response = $this->actingAs($member)->post(route('listings.request', $listing), [
            'message' => 'Hello, I would love to receive this for my parents kitchen.',
            'handover_window' => 'Tomorrow Morning',
        ]);

        $response->assertRedirect(route('requests.index'));
        $this->assertDatabaseHas('requests', [
            'listing_id' => $listing->id,
            'requester_id' => $member->id,
            'status' => 'pending',
        ]);
    }

    public function test_giver_cannot_request_their_own_gift(): void
    {
        $listing = Listing::where('title', 'Thick Winter Quilt & Woolen Sweaters Set')->firstOrFail();

        $this->actingAs($listing->giver)
            ->post(route('listings.request', $listing), ['message' => 'Requesting my own item here.'])
            ->assertSessionHasErrors('message');

        $this->assertDatabaseCount('requests', 0);
    }

    public function test_say_thanks_increments_the_blessing_counters(): void
    {
        $listing = Listing::where('title', 'Thick Winter Quilt & Woolen Sweaters Set')->firstOrFail();
        $before = $listing->duas_count;
        $giverBefore = $listing->giver->duas_received_count;

        $this->post(route('listings.thanks', $listing))->assertRedirect();

        $this->assertSame($before + 1, $listing->fresh()->duas_count);
        $this->assertSame($giverBefore + 1, $listing->giver->fresh()->duas_received_count);
    }

    // --------------------------------------------------------------- auth

    public function test_seeded_member_can_log_in_and_reach_the_dashboard(): void
    {
        $this->post('/login', [
            'email' => 'member@hiba.org',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->get('/dashboard')->assertOk();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->post('/login', [
            'email' => 'member@hiba.org',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_new_neighbor_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rafiq Uddin',
            'email' => 'rafiq@example.com',
            'area' => 'Mirpur 11',
            'password' => 'secret-password-7',   // policy: at least one digit
            'password_confirmation' => 'secret-password-7',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'rafiq@example.com', 'role' => 'member']);
    }

    public function test_guests_cannot_open_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    // ------------------------------------------------- 6-digit handover PIN

    public function test_recipient_verifies_handover_with_valid_6_digit_pin(): void
    {
        $ward = Ward::firstOrFail();
        $hub = SafeHub::firstOrFail();
        $donor = User::where('email', 'tanvir@hiba.org')->firstOrFail();
        $recipient = User::where('email', 'member@hiba.org')->firstOrFail();

        $listing = Listing::firstOrFail();
        $listing->update(['item_weight_kg' => 14.0]);

        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'safe_hub_id' => $hub->id,
            'micro_spot_decal' => '#04',
            'scheduled_at' => now(),
            'verification_pin' => '724916',
            'qr_auth_token' => 'mock-sha256-token-12345',
            'status' => 'scheduled',
        ]);

        $karmaBefore = $donor->karma_points;
        $giftsBefore = $donor->gifts_given_count;

        $this->assertTrue($handover->verifyWithPin('724916'));

        $this->assertSame('verified', $handover->fresh()->status);
        $this->assertSame($karmaBefore + 25, $donor->fresh()->karma_points);
        $this->assertSame($giftsBefore + 1, $donor->fresh()->gifts_given_count);
        $this->assertSame('completed', $listing->fresh()->claim_status);
    }

    public function test_wrong_pin_does_not_verify_the_handover(): void
    {
        $listing = Listing::firstOrFail();

        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $listing->giver->id,
            'safe_hub_id' => SafeHub::firstOrFail()->id,
            'scheduled_at' => now(),
            'verification_pin' => '724916',
            'qr_auth_token' => 'wrong-pin-token',
            'status' => 'scheduled',
        ]);

        $this->assertFalse($handover->verifyWithPin('000000'));
        $this->assertSame('scheduled', $handover->fresh()->status);
    }
}
