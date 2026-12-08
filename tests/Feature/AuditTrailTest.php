<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A5 — the audit trail.
 *
 * The old screen answered a different question than the one it appeared to answer: it showed
 * settings saves and resolved reports, and said nothing about suspended accounts, approved
 * listings, edited hubs or deleted campaigns. These tests are written from the steward's side —
 * "if I do this, will the log say so tomorrow?" — because that is the only claim the screen makes.
 */
class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    private function member(): User
    {
        return User::where('email', 'member@hiba.org')->firstOrFail();
    }

    // ------------------------------------------------------------------ it records the real actions

    public function test_suspending_an_account_is_recorded_with_who_and_whom(): void
    {
        $target = $this->member();

        $this->actingAs($this->steward())
            ->post(route('admin.users.suspend', $target))
            ->assertRedirect();

        $event = AuditEvent::latest('id')->firstOrFail();

        $this->assertSame('suspend', $event->action);
        $this->assertSame('User', $event->subject_type);
        $this->assertSame($target->id, $event->subject_id);
        $this->assertSame('Hiba Steward', $event->actor_name);
        $this->assertSame($target->name, $event->subject_label, 'the log says the person, not "3"');
        $this->assertStringContainsString('suspended', $event->sentence());
    }

    public function test_changing_a_role_records_the_new_role(): void
    {
        $target = $this->member();

        $this->actingAs($this->steward())
            ->post(route('admin.users.role', $target), ['role' => 'mediator'])
            ->assertRedirect();

        $event = AuditEvent::latest('id')->firstOrFail();

        $this->assertSame('role', $event->action);
        $this->assertSame('mediator', $event->changes['role'] ?? null);
    }

    public function test_a_settings_save_is_recorded_against_the_settings_screen(): void
    {
        $this->actingAs($this->steward())
            ->post(route('admin.system.save'), [
                'message' => 'Scheduled maintenance this evening, back by 9pm.',
                'enabled' => '1',
                'starts_at' => '', 'ends_at' => '',   // the browser sends these empty, it does not omit them
            ])
            ->assertRedirect();

        $event = AuditEvent::latest('id')->firstOrFail();

        $this->assertSame('update', $event->action, 'a settings save updates, it does not create');
        $this->assertSame('System settings', $event->subject_label, 'the label is the screen, not the verb');
        $this->assertNotNull($event->changes);
    }

    public function test_a_hub_toggle_is_recorded_against_the_hub_by_name(): void
    {
        $hub = \App\Models\SafeHub::firstOrFail();

        $this->actingAs($this->steward())
            ->post(route('admin.hubs.toggle', $hub))
            ->assertRedirect();

        $event = AuditEvent::latest('id')->firstOrFail();

        $this->assertSame('toggle', $event->action, 'the route name decides the verb, not the method');
        $this->assertSame($hub->name_en, $event->subject_label);
    }

    // ------------------------------------------------------------------ it stays quiet when nothing happened

    public function test_a_read_only_page_records_nothing(): void
    {
        $before = AuditEvent::count();

        $this->actingAs($this->steward())->get(route('admin.users'))->assertOk();

        $this->assertSame($before, AuditEvent::count(), 'looking is not doing');
    }

    public function test_a_failed_action_records_nothing(): void
    {
        $before = AuditEvent::count();

        // A validation failure: a redirect back with errors, nothing changed.
        $this->actingAs($this->steward())
            ->post(route('admin.users.role', $this->member()), ['role' => 'not-a-role']);

        $this->assertSame($before, AuditEvent::count(), 'an attempt that failed is not an event');
    }

    public function test_a_non_admin_request_records_nothing(): void
    {
        $before = AuditEvent::count();

        $this->actingAs($this->member())
            ->post(route('listings.store'), [])
            ->assertRedirect();

        $this->assertSame($before, AuditEvent::count(), 'member activity is not steward activity');
    }

    // ------------------------------------------------------------------ the part that must never break

    public function test_a_password_is_never_written_to_the_trail(): void
    {
        $this->actingAs($this->steward())
            ->post(route('admin.system.save'), [
                'message' => 'Scheduled maintenance this evening, back by 9pm.',
                'enabled' => '1',
                // Not fields this form reads — which is the point: whatever a request carries,
                // the trail must not become the place a secret leaks from.
                'smtp_password' => 'THIS-MUST-NEVER-BE-STORED',
                'api_key' => 'sk-live-do-not-store',
                'starts_at' => '', 'ends_at' => '',
            ])
            ->assertRedirect();

        $event = AuditEvent::latest('id')->firstOrFail();
        $stored = json_encode($event->changes, JSON_UNESCAPED_UNICODE);

        $this->assertStringNotContainsString('THIS-MUST-NEVER-BE-STORED', $stored);
        $this->assertStringNotContainsString('sk-live-do-not-store', $stored);
        $this->assertStringContainsString('(hidden)', $stored, 'the field is named, the value is not');
    }

    public function test_a_nested_secret_is_hidden_too(): void
    {
        $this->actingAs($this->steward())
            ->post(route('admin.storage.save'), [
                'driver' => 'local',
                'max_upload_mb' => 10, 'types' => 'jpg,png', 'thumb' => 80, 'card' => 80, 'hero' => 80,
                'r2' => ['bucket' => 'hiba', 'secret_key' => 'nested-secret-value'],
            ])
            ->assertRedirect();

        $stored = json_encode(AuditEvent::latest('id')->firstOrFail()->changes, JSON_UNESCAPED_UNICODE);

        $this->assertStringNotContainsString('nested-secret-value', $stored);
    }

    // ------------------------------------------------------------------ the screen itself

    public function test_the_screen_shows_the_recorded_actions(): void
    {
        $target = $this->member();
        $this->actingAs($this->steward())->post(route('admin.users.suspend', $target));

        $html = $this->actingAs($this->steward())->get(route('admin.audits'))->assertOk()->getContent();

        $this->assertStringContainsString('Hiba Steward', $html);
        $this->assertStringContainsString($target->name, $html);
        $this->assertStringContainsString('steward', $html, 'the role column reads "steward", not "admin"');
    }

    public function test_the_export_and_the_screen_read_the_same_table(): void
    {
        $this->actingAs($this->steward())->post(route('admin.users.suspend', $this->member()));

        $response = $this->actingAs($this->steward())->get(route('admin.audits.export'));
        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString('occurred_at', $csv);
        $this->assertStringContainsString('suspend', $csv);
    }

    public function test_the_steward_header_actually_switches_language(): void
    {
        // Found while testing A5: the admin header's "EN | বাংলা" pill was a <button> with no
        // href and no handler — decoration. A1 built the real switch and never included it here,
        // and the phone bar had none at all. Both now render the same partial.
        $html = $this->actingAs($this->steward())->get(route('admin.audits'))->assertOk()->getContent();

        $this->assertStringContainsString(route('locale.switch', 'bn'), $html, 'the switch links somewhere');
        $this->assertStringContainsString(route('locale.switch', 'en'), $html);
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'data-language-selector'),
            'desktop header and phone bar each carry one');
    }

    public function test_the_screen_says_so_when_nothing_is_being_recorded(): void
    {
        // Honest empty state: "nothing happened" and "nothing is recorded" must not look alike.
        $html = $this->actingAs($this->steward())->get(route('admin.audits'))->assertOk()->getContent();

        $this->assertStringContainsString('No steward actions recorded yet', $html);
        $this->assertStringContainsString('আজ / Today', $html);
    }
}
