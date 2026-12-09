<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Listing;
use App\Models\ListingDraft;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\DonationForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A6 — the give-an-item form.
 *
 * The form used to be thirteen fields in one column with a "Save Draft" button that only said
 * drafts do not exist. These tests hold the two promises made in its place:
 *
 *   · the steward decides what is asked, and a hidden field is never required;
 *   · a draft the member saved comes back, and publishing clears it.
 */
class DonationFormTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::where('email', 'member@hiba.org')->firstOrFail();
    }

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\HibaSeeder::class);

        // AdminSetting keeps a static memo and a cache entry; both outlive RefreshDatabase's
        // rollback inside one process. Without this, a test can read the previous test's settings.
        AdminSetting::forgetMemo();
        cache()->flush();
    }

    // ------------------------------------------------------------------ the form

    public function test_the_form_is_three_steps_and_starts_on_the_first(): void
    {
        $page = $this->actingAs($this->member())->get(route('listings.create'));

        $page->assertOk();
        $page->assertSee('Give an Item to a Neighbor in Need');

        // Every panel is in the DOM (so the form works without JS); only the first is not hidden.
        $this->assertSame(3, substr_count($page->getContent(), 'data-step-panel='));
        $this->assertSame(2, preg_match_all('/data-step-panel="[23]" class="hidden/', $page->getContent()));
    }

    public function test_the_old_save_draft_alert_is_gone(): void
    {
        $html = $this->actingAs($this->member())->get(route('listings.create'))->getContent();

        $this->assertStringNotContainsString('Drafts are not stored in this build', $html);
        $this->assertStringContainsString('data-save-draft', $html);
    }

    public function test_the_minimum_photo_count_is_enforced_when_a_steward_asks_for_one(): void
    {
        $settings = DonationForm::defaults();
        $settings['photo_min'] = 1;
        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();

        $this->assertSame(1, DonationForm::photoMin());

        $this->actingAs($this->member())->post(route('listings.store'), $this->payload())
            ->assertSessionHasErrors('photos');
    }

    public function test_a_hidden_field_is_not_drawn_and_not_required(): void
    {
        $settings = DonationForm::defaults();
        $settings['fields']['description']['on'] = false;
        $settings['fields']['description']['required'] = false;
        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();

        $html = $this->actingAs($this->member())->get(route('listings.create'))->getContent();
        $this->assertStringNotContainsString('id="donorNoteInput"', $html);

        // No description in the payload — and the listing still publishes.
        $payload = $this->payload();
        unset($payload['description']);

        $this->actingAs($this->member())->post(route('listings.store'), $payload)->assertRedirect();
        $this->assertNotNull(Listing::where('title', $payload['title'])->first());
    }

    public function test_the_structural_fields_cannot_be_switched_off(): void
    {
        $settings = DonationForm::defaults();

        foreach (array_merge(DonationForm::STRUCTURAL, DonationForm::PINNED) as $field) {
            $settings['fields'][$field] = ['on' => false, 'required' => false];
        }

        $settings['fields']['consent'] = ['on' => false, 'required' => false];

        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();

        foreach (DonationForm::STRUCTURAL as $field) {
            $this->assertTrue(DonationForm::shows($field), $field.' must stay on the form');
        }

        // The pledge is always on *and* always asked — hiding it would publish a gift nobody promised.
        $this->assertTrue(DonationForm::shows('consent'));
        $this->assertTrue(DonationForm::requires('consent'));

        // The description is the one field of that family a steward may hide.
        $settings['fields']['description'] = ['on' => false, 'required' => false];
        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();
        $this->assertFalse(DonationForm::shows('description'));
    }

    public function test_a_required_field_really_blocks_publication(): void
    {
        $payload = $this->payload();
        unset($payload['title']);

        $this->actingAs($this->member())->post(route('listings.store'), $payload)
            ->assertSessionHasErrors('title');

        $this->assertSame(0, Listing::where('title', 'like', 'A6%')->count());
    }

    public function test_the_steps_can_be_switched_off_without_breaking_the_form(): void
    {
        $settings = DonationForm::defaults();
        $settings['steps_on'] = false;
        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();

        $this->get(route('listings.create'))->assertOk();
        $this->assertFalse(DonationForm::stepsOn());
    }

    // ----------------------------------------------------------------- the drafts

    public function test_a_draft_is_saved_for_the_member_who_saved_it(): void
    {
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), [
            'draft' => ['title' => 'অর্ধেক লেখা উপহার', 'description' => 'বর্ণনা'],
            'step' => 2,
        ])->assertOk()->assertJson(['ok' => true, 'kept' => 2]);

        $draft = ListingDraft::where('user_id', $this->member()->id)->firstOrFail();
        $this->assertSame('অর্ধেক লেখা উপহার', $draft->payload['title']);
        $this->assertSame(2, $draft->step);
    }

    public function test_only_one_draft_per_member_and_it_overwrites_rather_than_piles_up(): void
    {
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), ['draft' => ['title' => 'প্রথম']]);
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), ['draft' => ['title' => 'দ্বিতীয়']]);

        $this->assertSame(1, ListingDraft::where('user_id', $this->member()->id)->count());
        $this->assertSame('দ্বিতীয়', ListingDraft::where('user_id', $this->member()->id)->value('payload')['title']);
    }

    public function test_a_draft_keeps_no_fields_it_does_not_own_and_no_ids_that_are_not_numbers(): void
    {
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), [
            'draft' => [
                'title' => 'শিরোনাম',
                'is_admin' => true,                 // not the form's field
                'safe_hub_id' => 'গুলশান হাব · 5.7 km',   // a label where an id belongs
                'location_id' => '5108',            // a real id survives
                'user_id' => 1,                     // never taken from a request
            ],
        ])->assertOk();

        $payload = ListingDraft::where('user_id', $this->member()->id)->value('payload');

        $this->assertArrayNotHasKey('is_admin', $payload);
        $this->assertArrayNotHasKey('user_id', $payload);
        $this->assertArrayNotHasKey('safe_hub_id', $payload);
        $this->assertSame('5108', (string) $payload['location_id']);
    }

    public function test_a_saved_draft_comes_back_on_the_form(): void
    {
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), [
            'draft' => ['title' => 'খসড়া থেকে ফিরে আসা উপহার', 'description' => 'যেখানে রেখেছিলাম'],
            'step' => 2,
        ]);

        $page = $this->actingAs($this->member())->get(route('listings.create'));

        $page->assertOk();
        $page->assertSee('খসড়া থেকে ফিরে আসা উপহার');
        $page->assertSee('আপনার একটি অসম্পূর্ণ খসড়া আছে');
        // the review banner should not be shown to a different member
        $other = User::whereNot('email', $this->member()->email)->firstOrFail();
        $this->actingAs($other)->get(route('listings.create'))->assertDontSee('আপনার একটি অসম্পূর্ণ খসড়া আছে');
    }

    public function test_publishing_removes_the_draft(): void
    {
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), ['draft' => ['title' => 'যা থাকবে না']]);
        $this->assertSame(1, ListingDraft::count());

        $this->actingAs($this->member())->post(route('listings.store'), $this->payload())->assertRedirect();

        $this->assertSame(0, ListingDraft::count(), 'a draft must not survive the gift it became');
    }

    public function test_discarding_a_draft_returns_a_clean_form(): void
    {
        $this->actingAs($this->member())->postJson(route('listings.draft.save'), ['draft' => ['title' => 'মুছে যাবে']]);

        $this->actingAs($this->member())->post(route('listings.draft.discard'))->assertRedirect(route('listings.create'));

        $this->assertSame(0, ListingDraft::count());
        $this->actingAs($this->member())->get(route('listings.create'))->assertDontSee('মুছে যাবে');
    }

    public function test_a_guest_has_no_draft_and_the_form_still_opens(): void
    {
        $this->get(route('listings.create'))->assertOk();
        $this->postJson(route('listings.draft.save'), ['draft' => ['title' => 'x']])->assertUnauthorized();
    }

    public function test_drafts_can_be_switched_off_by_a_steward(): void
    {
        $settings = DonationForm::defaults();
        $settings['draft_on'] = false;
        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();

        $html = $this->actingAs($this->member())->get(route('listings.create'))->getContent();
        $this->assertStringNotContainsString('data-draft-button', $html);

        $this->actingAs($this->member())->postJson(route('listings.draft.save'), ['draft' => ['title' => 'x']])
            ->assertStatus(409);
    }

    // ------------------------------------------------------------------ the admin screen

    public function test_the_form_settings_are_for_stewards_only(): void
    {
        $this->get(route('admin.donation'))->assertRedirect();
        $this->actingAs($this->member())->get(route('admin.donation'))->assertForbidden();
        $this->actingAs($this->member())->post(route('admin.donation.save'), [])->assertForbidden();
        $this->actingAs($this->steward())->get(route('admin.donation'))->assertOk();
    }

    public function test_a_steward_can_switch_a_field_off_from_the_screen(): void
    {
        $this->actingAs($this->steward())->post(route('admin.donation.save'), [
            'fields' => [
                'photos' => ['on' => '1'],
                'title' => ['on' => '1', 'required' => '1'],
                'publish' => ['on' => '1'],
            ],
            'photo_min' => 0,
            'steps_on' => '1',
            'draft_on' => '1',
        ])->assertRedirect();

        AdminSetting::forgetMemo();
        cache()->flush();

        $this->assertFalse(DonationForm::shows('pin_note'), 'a field the form did not send is off');
        $this->assertTrue(DonationForm::shows('title'));
        $this->assertTrue(DonationForm::shows('consent'), 'the pledge is never off');
    }

    public function test_the_reset_button_restores_the_shipped_form(): void
    {
        $settings = DonationForm::defaults();
        $settings['fields']['photos']['on'] = false;
        AdminSetting::put('donation.form', $settings);
        AdminSetting::forgetMemo();
        cache()->flush();

        $this->actingAs($this->steward())->post(route('admin.donation.reset'))->assertRedirect();

        AdminSetting::forgetMemo();
        cache()->flush();
        $this->assertTrue(DonationForm::shows('photos'));
    }

    // ---------------------------------------------------------------------- helpers

    /** A complete, valid payload — the form as a member would fill it. */
    private function payload(): array
    {
        return [
            'title' => 'A6 পরীক্ষার উপহার',
            'description' => 'ধাপ A6-এর পরীক্ষার জন্য একটি উপহার।',
            'category' => 'books_study',
            'condition' => 'gently-used',
            'handover_mode' => 'pickup',
            'safe_hub_id' => SafeHub::where('is_active', true)->value('id'),
            'visible_days' => 7,
            'consent' => '1',
        ];
    }

    /** @test */
    public function the_step_bar_sits_outside_every_step_panel(): void
    {
        // It lived inside step 2's panel for a while: step 1 had no way forward and no draft
        // button, and nothing caught it. A member must not have to reach step 2 to see the bar.
        $html = $this->actingAs($this->member())->get(route('listings.create'))->getContent();

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();
        $xp = new \DOMXPath($dom);

        $bars = $xp->query('//*[@data-step-bar]');
        $this->assertSame(1, $bars->length, 'exactly one step bar');

        $bar = $bars->item(0);
        while ($bar && $bar->nodeType === XML_ELEMENT_NODE) {
            $this->assertFalse(
                $bar->hasAttribute('data-step-panel'),
                'the step bar must not live inside a step panel — step 1 would lose it'
            );
            $bar = $bar->parentNode;
            if ($bar && $bar->nodeName === 'form') {
                break;
            }
        }

        // …and it is inside the form, or its buttons would post nothing / reset it.
        $this->assertNotNull($xp->query('//form[@id="createListingForm"]//*[@data-step-bar]')->item(0));
        $this->assertNotNull($xp->query('//form[@id="createListingForm"]//*[@data-save-draft]')->item(0));
    }

    /** @test */
    public function a_step_one_member_gets_the_bar_and_its_draft_button(): void
    {
        $html = $this->actingAs($this->member())->get(route('listings.create'))->getContent();

        // Step 1 is the panel that opens; the bar and the draft button must be reachable then,
        // not hidden behind a later step.
        $this->assertMatchesRegularExpression('/data-step-panel="1"[^>]*class="flex/', $html);
        // one drawn element each (the count also matches the JS that reads them by selector)
        $this->assertSame(1, preg_match_all('/<div[^>]*\sdata-step-bar[\s>]/', $html));
        $this->assertSame(1, preg_match_all('/<button[^>]*\sdata-draft-button[\s>]/', $html));
    }

}
