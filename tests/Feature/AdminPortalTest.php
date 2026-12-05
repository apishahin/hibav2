<?php

namespace Tests\Feature;

use App\Models\AbuseReport;
use App\Models\AdminSetting;
use App\Models\Campaign;
use App\Models\GratitudeNote;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HibaSeeder::class);
    }

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    private function member(): User
    {
        return User::where('email', 'member@hiba.org')->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    */

    public function test_guests_are_redirected_from_the_portal(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/admin/branding-and-appearance')->assertRedirect('/login');
    }

    public function test_plain_members_are_forbidden(): void
    {
        $this->actingAs($this->member());

        $this->get('/admin')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/listings-queue')->assertForbidden();
    }

    public function test_stewards_reach_every_screen(): void
    {
        $this->actingAs($this->steward());

        foreach ([
            '/admin', '/admin/analytics', '/admin/listings-queue', '/admin/abuse-reports',
            '/admin/verifications', '/admin/campaigns', '/admin/stories-wall', '/admin/users',
            '/admin/courier-apis', '/admin/sms-gateways', '/admin/branding-and-appearance',
            '/admin/languages', '/admin/general-settings', '/admin/audits', '/admin/search?q=winter',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Moderation
    |--------------------------------------------------------------------------
    */

    public function test_steward_can_unlist_and_approve_a_listing(): void
    {
        $this->actingAs($this->steward());
        $listing = Listing::where('claim_status', 'available')->firstOrFail();

        $this->post(route('admin.listings.unlist', $listing))->assertRedirect();
        $this->assertSame('draft', $listing->fresh()->claim_status);
        $this->assertNull($listing->fresh()->published_at);

        $this->post(route('admin.listings.approve', $listing))->assertRedirect();
        $this->assertSame('available', $listing->fresh()->claim_status);
        $this->assertNotNull($listing->fresh()->published_at);
    }

    public function test_resolving_an_abuse_report_records_the_decision(): void
    {
        $this->actingAs($steward = $this->steward());
        $report = AbuseReport::where('status', 'open')->firstOrFail();

        $this->post(route('admin.abuse.resolve', $report), [
            'status' => 'resolved',
            'resolution_note' => 'Confirmed duplicate — removed from feed.',
        ])->assertRedirect();

        $report->refresh();
        $this->assertSame('resolved', $report->status);
        $this->assertSame($steward->name, $report->handled_by);
        $this->assertNotNull($report->resolved_at);
        $this->assertStringContainsString('duplicate', $report->resolution_note);
    }

    public function test_abuse_resolution_rejects_an_unknown_status(): void
    {
        $this->actingAs($this->steward());
        $report = AbuseReport::firstOrFail();

        $this->post(route('admin.abuse.resolve', $report), ['status' => 'banished'])
            ->assertSessionHasErrors('status');
    }

    public function test_verifying_and_revoking_a_mediator(): void
    {
        $this->actingAs($this->steward());
        $user = User::whereNull('mediator_verified_at')->where('role', 'member')->firstOrFail();

        $this->post(route('admin.verifications.approve', $user))->assertRedirect();
        $this->assertTrue((bool) $user->fresh()->is_active_mediator);
        $this->assertNotNull($user->fresh()->mediator_verified_at);
        $this->assertNotNull($user->fresh()->mediator_license_id);

        $this->post(route('admin.verifications.revoke', $user))->assertRedirect();
        $this->assertFalse((bool) $user->fresh()->is_active_mediator);
        $this->assertNull($user->fresh()->mediator_verified_at);
    }

    /*
    |--------------------------------------------------------------------------
    | Community & growth
    |--------------------------------------------------------------------------
    */

    public function test_campaign_publish_and_feature_toggles_flip(): void
    {
        $this->actingAs($this->steward());
        $campaign = Campaign::firstOrFail();
        $wasActive = $campaign->is_active;
        $wasFeatured = $campaign->is_featured;

        $this->post(route('admin.campaigns.toggle', $campaign))->assertRedirect();
        $this->assertSame(! $wasActive, $campaign->fresh()->is_active);

        $this->post(route('admin.campaigns.feature', $campaign))->assertRedirect();
        $this->assertSame(! $wasFeatured, $campaign->fresh()->is_featured);
    }

    public function test_hiding_a_gratitude_note_from_the_public_wall(): void
    {
        $this->actingAs($this->steward());
        $note = GratitudeNote::where('is_public', true)->firstOrFail();

        $this->post(route('admin.stories.toggle', $note))->assertRedirect();
        $this->assertFalse((bool) $note->fresh()->is_public);
    }

    public function test_roles_can_be_changed_but_not_for_yourself(): void
    {
        $this->actingAs($steward = $this->steward());
        $target = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->post(route('admin.users.role', $target), ['role' => 'mediator'])->assertRedirect();
        $this->assertSame('mediator', $target->fresh()->role);

        $this->post(route('admin.users.role', $steward), ['role' => 'member'])
            ->assertSessionHasErrors('role');
        $this->assertTrue($steward->fresh()->isAdmin());
    }

    public function test_suspending_and_reinstating_a_member(): void
    {
        $this->actingAs($this->steward());
        $target = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->post(route('admin.users.suspend', $target))->assertRedirect();
        $this->assertSame('suspended', $target->fresh()->trust_label);
        $this->assertNotNull($target->fresh()->suspended_at);

        // A suspended member is actually shut out — the label used to be decoration.
        $this->actingAs($target->fresh())->get('/listings')->assertRedirect(route('login'));

        $this->actingAs($this->steward());
        $this->post(route('admin.users.suspend', $target))->assertRedirect();
        $this->assertNull($target->fresh()->trust_label);
        $this->assertNull($target->fresh()->suspended_at);
    }

    public function test_member_list_exports_id_and_contacts_as_separate_columns(): void
    {
        $this->actingAs($this->steward());

        $csv = $this->get(route('admin.users.export'))->assertOk()->streamedContent();
        $header = str_getcsv(strtok($csv, "\n"));
        $this->assertContains('id', $header);
        $this->assertContains('mobile', $header);
        $this->assertContains('email', $header);
        // no secrets in an export a steward can download
        foreach (['password', 'remember_token', 'phone_proxy_token', 'qr_auth_token'] as $secret) {
            $this->assertNotContains($secret, $header);
        }

        $sms = $this->get(route('admin.users.mobiles'))->assertOk()->getContent();
        $this->assertStringContainsString('id', $sms);
        $this->assertStringContainsString('mobile', $sms);
    }

    public function test_member_list_can_be_filtered_by_id_or_mobile(): void
    {
        $this->actingAs($this->steward());
        $target = User::where('email', 'nusrat@hiba.org')->firstOrFail();

        $byId = $this->get(route('admin.users', ['q' => (string) $target->id]))->assertOk();
        $byId->assertSee($target->name);

        $this->get(route('admin.users', ['q' => $target->phone]))->assertOk()->assertSee($target->name);
    }

    /*
    |--------------------------------------------------------------------------
    | Settings, branding, theme propagation
    |--------------------------------------------------------------------------
    */

    public function test_branding_tokens_are_saved_and_applied_to_the_public_site(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.branding.save'), [
            'theme_override_enabled' => '1',
            'tokens' => [
                'color_primary' => '#4338CA',
                'color_primary_hover' => '#3730A3',
                'color_primary_light' => '#EEF2FF',
                'color_secondary' => '#E11D48',
                'color_secondary_light' => '#FFE4E6',
                'color_canvas' => '#F8FAF9',
                'color_card' => '#FFFFFF',
            ],
        ])->assertRedirect(route('admin.branding'));

        $theme = AdminSetting::get('theme');
        $this->assertTrue($theme['theme_override_enabled']);
        $this->assertSame('#4338CA', $theme['tokens']['color_primary']);

        // The public home must now carry the override stylesheet.
        $this->get('/')->assertOk()->assertSee('hiba-theme-overrides', false)->assertSee('#4338CA', false);
    }

    public function test_branding_rejects_a_malformed_hex_value(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.branding.save'), [
            'tokens' => ['color_primary' => 'emerald'],
        ])->assertSessionHasErrors('tokens.color_primary');
    }

    public function test_reset_clears_the_override_from_the_public_site(): void
    {
        $this->actingAs($this->steward());

        AdminSetting::put('theme', [
            'theme_override_enabled' => true,
            'tokens' => ['color_primary' => '#4338CA'],
        ]);
        cache()->flush();

        $this->post(route('admin.branding.reset'))->assertRedirect(route('admin.branding'));

        $this->assertFalse(AdminSetting::get('theme')['theme_override_enabled']);
        $this->get('/')->assertOk()->assertDontSee('hiba-theme-overrides', false);
    }

    public function test_loading_a_preset_writes_its_tokens(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.branding.preset', 'indigo'))->assertRedirect(route('admin.branding'));

        $this->assertSame('#4338CA', AdminSetting::get('theme')['tokens']['color_primary']);
    }

    public function test_unknown_preset_is_a_404(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.branding.preset', 'neon-cyberpunk'))->assertNotFound();
    }

    public function test_sms_and_courier_settings_persist_without_echoing_the_key(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.sms.save'), [
            'provider' => 'alpha_sms',
            'sender_id' => 'HIBA-OTP',
            'otp_length' => 6,
            'otp_ttl' => 4,
            'api_key' => 'super-secret-key',
            'enabled' => '1',
        ])->assertRedirect();

        $this->assertSame('alpha_sms', AdminSetting::get('sms.provider'));
        $this->assertSame('super-secret-key', AdminSetting::get('sms.api_key'));

        // The screen shows only that a key exists, never the key itself.
        $this->get(route('admin.sms'))->assertOk()
            ->assertSee('a key is stored')
            ->assertDontSee('super-secret-key');
    }

    public function test_general_settings_and_languages_save(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.settings.save'), [
            'platform_name' => 'Hiba',
            'support_email' => 'help@hiba.org',
            'hub_name' => 'Dhaka City',
            'handover_ttl' => 36,
        ])->assertRedirect();

        $this->assertSame('help@hiba.org', AdminSetting::get('general.support_email'));
        $this->assertSame(36, AdminSetting::get('general.handover_ttl'));

        $this->post(route('admin.languages.save'), [
            'default' => 'bn',
            'secondary' => 'en',
        ])->assertRedirect();

        $this->assertSame('bn', AdminSetting::get('locale.default'));
    }

    public function test_language_defaults_cannot_be_identical(): void
    {
        $this->actingAs($this->steward());

        $this->post(route('admin.languages.save'), ['default' => 'en', 'secondary' => 'en'])
            ->assertSessionHasErrors('secondary');
    }

    public function test_search_finds_listings_members_and_reports(): void
    {
        $this->actingAs($this->steward());
        $listing = Listing::firstOrFail();

        $this->get(route('admin.search', ['q' => $listing->title]))
            ->assertOk()
            ->assertSee($listing->title);

        $this->get(route('admin.search', ['q' => 'RPT-4412']))
            ->assertOk()
            ->assertSee('RPT-4412');
    }
}
