<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Handover;
use App\Models\HibaNotification;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Database\Seeders\HibaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HibaSeeder::class);
        $this->member = User::where('email', 'member@hiba.org')->firstOrFail();
    }

    // ------------------------------------------------------------- messages

    public function test_messages_page_lists_the_members_conversations(): void
    {
        $response = $this->actingAs($this->member)->get('/messages');

        $response->assertOk();
        $response->assertSee('Messages');
        $response->assertSee('Fahim Ahmed');
    }

    public function test_opening_a_conversation_renders_its_thread(): void
    {
        $conversation = Conversation::where('giver_id', $this->member->id)->firstOrFail();

        $response = $this->actingAs($this->member)->get(route('messages.show', $conversation));

        $response->assertOk();
        $response->assertSee($conversation->listing->title);
    }

    public function test_member_can_send_a_message_and_it_persists(): void
    {
        $conversation = Conversation::where('giver_id', $this->member->id)->firstOrFail();
        $before = Message::count();

        $this->actingAs($this->member)
            ->post(route('messages.store', $conversation), ['body' => 'See you at the main gate inshaAllah.'])
            ->assertRedirect(route('messages.show', $conversation));

        $this->assertSame($before + 1, Message::count());
        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $this->member->id,
            'body' => 'See you at the main gate inshaAllah.',
        ]);
    }

    public function test_outsider_cannot_read_someone_elses_conversation(): void
    {
        $conversation = Conversation::firstOrFail();
        $outsider = User::where('email', 'steward@hiba.org')->firstOrFail();

        $this->actingAs($outsider)
            ->get(route('messages.show', $conversation))
            ->assertForbidden();
    }

    public function test_message_body_is_required(): void
    {
        $conversation = Conversation::firstOrFail();

        $this->actingAs($this->member)
            ->post(route('messages.store', $conversation), ['body' => ''])
            ->assertSessionHasErrors('body');
    }

    // -------------------------------------------------------- notifications

    public function test_notifications_page_renders_for_the_member(): void
    {
        $this->actingAs($this->member)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('Clear Unread');
    }

    public function test_clear_unread_marks_everything_read(): void
    {
        $this->assertGreaterThan(0, HibaNotification::where('user_id', $this->member->id)->unread()->count());

        $this->actingAs($this->member)->post(route('notifications.clear'))->assertRedirect();

        $this->assertSame(0, HibaNotification::where('user_id', $this->member->id)->unread()->count());
    }

    public function test_member_cannot_mark_another_users_notification_read(): void
    {
        $someoneElses = HibaNotification::where('user_id', '!=', $this->member->id)->first();

        if (! $someoneElses) {
            $other = User::where('email', 'fahim@hiba.org')->firstOrFail();
            $someoneElses = HibaNotification::create([
                'user_id' => $other->id, 'type' => 'handover',
                'title' => 'Private alert', 'icon' => 'notifications',
            ]);
        }

        $this->actingAs($this->member)
            ->post(route('notifications.read', $someoneElses))
            ->assertForbidden();
    }

    // ------------------------------------------------------------ handovers

    public function test_recipient_sees_the_six_digit_pass_screen(): void
    {
        $handover = Handover::firstOrFail();

        $this->actingAs($this->member)
            ->get(route('handovers.pin', $handover))
            ->assertOk()
            ->assertSee('৬-সংখ্যার কোড');   // the keypad screen's real heading
    }

    public function test_correct_pin_verifies_the_handover_and_completes_listing(): void
    {
        $handover = Handover::firstOrFail();
        $listing = $handover->listing;
        $donor = $handover->donor;
        $karmaBefore = $donor->karma_points;

        $this->actingAs($this->member)
            ->post(route('handovers.verify', $handover), ['pin' => $handover->verification_pin])
            ->assertRedirect(route('handovers.success', $handover));

        $this->assertSame('verified', $handover->fresh()->status);
        $this->assertSame('completed', $listing->fresh()->claim_status);
        $this->assertSame($karmaBefore + 25, $donor->fresh()->karma_points);
    }

    public function test_wrong_pin_is_rejected_and_handover_stays_scheduled(): void
    {
        $handover = Handover::firstOrFail();

        $this->actingAs($this->member)
            ->post(route('handovers.verify', $handover), ['pin' => '000000'])
            ->assertSessionHasErrors('pin');

        $this->assertSame('scheduled', $handover->fresh()->status);
    }

    public function test_outsider_cannot_open_someone_elses_handover_pass(): void
    {
        $handover = Handover::firstOrFail();
        $outsider = User::where('email', 'steward@hiba.org')->firstOrFail();

        $this->actingAs($outsider)
            ->get(route('handovers.pin', $handover))
            ->assertForbidden();
    }

    public function test_guests_are_redirected_from_member_pages(): void
    {
        $this->get('/messages')->assertRedirect(route('login'));
        $this->get('/notifications')->assertRedirect(route('login'));
    }
}
