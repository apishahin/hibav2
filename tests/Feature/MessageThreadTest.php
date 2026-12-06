<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ D — the messages screen stopped printing one seeded PIN and one seeded landmark on
 * every thread. These tests hold the replacement to what the rows actually say.
 */
class MessageThreadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function member(): User
    {
        return User::where('email', 'member@hiba.org')->firstOrFail();
    }

    public function test_tabs_count_the_members_own_conversations(): void
    {
        $member = $this->member();

        $conversations = Conversation::forUser($member)->get();
        $live = $conversations->where('status', 'handover_live')->count();

        $response = $this->actingAs($member)->get('/messages');

        $response->assertOk();
        $response->assertSee($conversations->count().'');
        $response->assertSee('চলমান হস্তান্তর ('.$live.')');
    }

    public function test_a_thread_without_a_handover_does_not_print_a_pin(): void
    {
        $member = $this->member();

        // Conversation 2 has no handover: the old screen still showed the seeded 724910.
        $conversation = Conversation::forUser($member)
            ->whereDoesntHave('listing')
            ->first() ?? Conversation::forUser($member)->get()
                ->first(fn ($c) => ! \App\Models\Handover::where('listing_id', $c->listing_id)
                    ->whereIn('status', ['scheduled', 'in_progress'])->exists());

        $this->assertNotNull($conversation, 'no conversation without a handover in the fixture');

        $response = $this->actingAs($member)->get(route('messages.show', $conversation));

        $response->assertOk();
        $response->assertSee('কোনো হস্তান্তর এখনো নির্ধারিত হয়নি', false);
        $response->assertDontSee('724910');
    }

    public function test_a_thread_with_a_live_handover_shows_that_handovers_pin(): void
    {
        $member = $this->member();
        $conversation = Conversation::forUser($member)->firstOrFail();

        // Build the arrangement in the test instead of hoping the fixture has one.
        \App\Models\Handover::where('listing_id', $conversation->listing_id)->delete();
        $handover = \App\Models\Handover::create([
            'listing_id' => $conversation->listing_id,
            'donor_id' => $conversation->giver_id,
            'recipient_id' => $conversation->recipient_id,
            'method' => 'hub',
            'safe_hub_id' => \App\Models\SafeHub::where('is_active', true)->value('id'),
            'verification_pin' => '314159',
            'qr_auth_token' => str_repeat('a', 64),
            'scheduled_at' => now()->addDay(),
            'deadline_at' => now()->addDays(3),
            'status' => 'scheduled',
        ]);

        $response = $this->actingAs($member)->get(route('messages.show', $conversation));

        $response->assertOk();
        foreach (str_split('314159') as $digit) {
            $response->assertSee($digit);
        }
        $response->assertSee(route('handovers.reschedule', $handover), false);
        $response->assertDontSee('কোনো হস্তান্তর এখনো নির্ধারিত হয়নি', false);
    }

    public function test_a_member_can_delete_their_own_fresh_message(): void
    {
        $member = $this->member();
        $conversation = Conversation::forUser($member)->firstOrFail();

        $mine = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $member->id,
            'body' => 'ভুল করে পাঠানো বার্তা',
        ]);

        $this->actingAs($member)
            ->delete(route('messages.destroy', [$conversation, $mine]))
            ->assertRedirect(route('messages.show', $conversation));

        $this->assertDatabaseMissing('messages', ['id' => $mine->id]);
    }

    public function test_a_member_cannot_delete_someone_elses_message(): void
    {
        $member = $this->member();
        $conversation = Conversation::forUser($member)->firstOrFail();

        $theirs = $conversation->messages()->where('sender_id', '!=', $member->id)->firstOrFail();

        $this->actingAs($member)
            ->delete(route('messages.destroy', [$conversation, $theirs]))
            ->assertForbidden();

        $this->assertDatabaseHas('messages', ['id' => $theirs->id]);
    }

    public function test_an_old_message_is_no_longer_deletable(): void
    {
        $member = $this->member();
        $conversation = Conversation::forUser($member)->firstOrFail();

        $old = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $member->id,
            'body' => 'পুরনো বার্তা',
        ]);
        $old->forceFill(['created_at' => now()->subHour()])->save();

        $this->actingAs($member)
            ->delete(route('messages.destroy', [$conversation, $old]))
            ->assertForbidden();
    }

    public function test_outside_a_thread_no_pin_is_printed(): void
    {
        $response = $this->actingAs($this->member())->get('/messages?lean=1');

        $response->assertOk();
        $response->assertSee('বাঁ দিকের তালিকা থেকে একজন প্রতিবেশী বেছে নিন', false);
        $response->assertDontSee('724910');
    }
}
