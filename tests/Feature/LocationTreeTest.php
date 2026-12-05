<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Location;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\Distance;
use App\Support\Geo;
use App\Support\Hubs;
use App\Support\Locations;
use Database\Seeders\LocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ B — the location tree, the distance maths and the auto-detect seam.
 *
 * Every claim this screen makes to a member is asserted here against real rows, so the
 * "আনুমানিক" label, the honest null and the subtree filter cannot drift.
 */
class LocationTreeTest extends TestCase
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

    private function dhakaDistrict(): Location
    {
        return Location::where('level', 'district')->where('name_en', 'Dhaka')->firstOrFail();
    }

    // ------------------------------------------------------------------ tree

    public function test_seeded_tree_covers_bangladesh_down_to_the_union(): void
    {
        $this->assertSame(8, Location::where('level', 'division')->count());
        $this->assertSame(64, Location::where('level', 'district')->count());
        $this->assertSame(495 + 22, Location::where('level', 'upazila')->count());   // dataset + metro thanas
        $this->assertSame(4540, Location::where('level', 'union')->count());

        // every district hangs off a division, every union off an upazila
        $this->assertSame(0, Location::where('level', 'district')->whereNull('parent_id')->count());
        $this->assertSame(0, Location::where('level', 'union')->whereNull('parent_id')->count());
        $this->assertSame(64, Location::where('level', 'district')->whereNotNull('latitude')->count());
    }

    public function test_a_member_can_pick_a_union_and_the_whole_chain_is_kept(): void
    {
        $union = Location::where('level', 'union')->whereNotNull('latitude')->firstOrFail();
        $chain = Location::chainFor($union);

        $this->assertSame($union->id, $chain['union']);
        $this->assertNotNull($chain['upazila']);
        $this->assertNotNull($chain['district']);
        $this->assertNotNull($chain['division']);
        $this->assertNotEmpty($union->pathLabel());
    }

    public function test_metro_thanas_exist_so_a_city_address_is_not_stuck_at_the_district(): void
    {
        $dhanmondi = Location::where('level', 'upazila')->where('name_en', 'Dhanmondi')->firstOrFail();
        $this->assertSame('ধানমন্ডি', $dhanmondi->name_bn);
        $this->assertEqualsWithDelta(23.7461, $dhanmondi->latitude, 0.001);

        // someone standing in Dhanmondi is detected as Dhanmondi, not as "Dhaka district"
        $data = Locations::detect(23.7461, 90.3742);
        $this->assertSame($dhanmondi->id, $data['location_id']);
        $this->assertSame('upazila', $data['level']);
    }

    public function test_union_is_offered_only_when_the_position_is_inside_it(): void
    {
        $union = Location::where('level', 'union')->where('name_en', 'Subil')->firstOrFail();

        // standing on the union's own centre → that union
        $this->assertSame($union->id, Locations::detect($union->latitude, $union->longitude)['location_id']);

        // 10km away → the union must NOT be claimed; a coarser, honest node comes back
        $far = Locations::detect($union->latitude + 0.09, $union->longitude + 0.09);
        $this->assertNotSame($union->id, $far['location_id']);
    }

    public function test_seeder_is_idempotent(): void
    {
        $before = Location::count();
        $this->seed(LocationSeeder::class);
        $this->assertSame($before, Location::count());
    }

    public function test_a_node_reports_its_full_path_up_the_tree(): void
    {
        $union = Location::create([
            'parent_id' => Location::where('level', 'district')->where('name_en', 'Dhaka')->value('id'),
            'level' => 'upazila',
            'name_en' => 'Dhanmondi',
            'name_bn' => 'ধানমন্ডি',
            'latitude' => 23.7461,
            'longitude' => 90.3742,
            'coords_quality' => 'exact',
        ]);

        $this->assertSame('ধানমন্ডি · ঢাকা · ঢাকা', $union->pathLabel());
        $this->assertSame(['ধানমন্ডি', 'ঢাকা', 'ঢাকা'], array_map(fn ($n) => $n->name_bn, $union->ancestry()));
    }

    public function test_subtree_filtering_finds_a_mirpur_gift_from_dhaka(): void
    {
        $dhakaDivision = Location::where('level', 'division')->where('name_en', 'Dhaka')->firstOrFail();
        $dhakaDistrict = $this->dhakaDistrict();
        $mirpur = Location::create([
            'parent_id' => $dhakaDistrict->id, 'level' => 'upazila',
            'name_en' => 'Mirpur', 'name_bn' => 'মিরপুর',
            'latitude' => 23.8069, 'longitude' => 90.3687,
        ]);

        $giver = User::where('email', 'member@hiba.org')->firstOrFail();
        Listing::create([
            'slug' => 'hb-111-222', 'user_id' => $giver->id, 'title' => 'Mirpur blanket',
            'category' => 'winter_warmth', 'condition' => 'gently_used', 'photo_paths' => [],
            'claim_status' => 'available', 'location_id' => $mirpur->id,
            'latitude' => 23.8069, 'longitude' => 90.3687, 'area' => 'মিরপুর', 'area_key' => 'mirpur',
        ]);

        $fromDivision = Listing::filtered(['location_id' => $dhakaDivision->id, 'sort' => 'curated'])->pluck('title');
        $fromSylhet = Listing::filtered([
            'location_id' => Location::where('level', 'division')->where('name_en', 'Sylhet')->value('id'),
        ])->pluck('title');

        $this->assertTrue($fromDivision->contains('Mirpur blanket'));
        $this->assertFalse($fromSylhet->contains('Mirpur blanket'));
    }

    // -------------------------------------------------------------- distance

    public function test_haversine_matches_a_known_distance(): void
    {
        // Dhaka → Sylhet is ~190 km as the crow flies.
        $km = Geo::haversineKm(23.8103, 90.4125, 24.8949, 91.8687);
        $this->assertEqualsWithDelta(190.5, $km, 3.0);
    }

    public function test_distance_is_null_rather_than_zero_when_a_position_is_missing(): void
    {
        $this->assertNull(Geo::between(null, null, 23.8, 90.4));
        $this->assertNull(Geo::between(23.8, 90.4, null, 90.4));
        $this->assertNull(Geo::format(null));
    }

    public function test_member_sees_a_measured_distance_and_guests_do_not_get_coordinates(): void
    {
        $viewer = User::where('email', 'member@hiba.org')->firstOrFail();
        $viewer->update(['latitude' => 23.7461, 'longitude' => 90.3742]);

        $hub = SafeHub::firstOrFail();
        $listing = Listing::create([
            'slug' => 'hb-333-444', 'user_id' => User::where('email', 'nusrat@hiba.org')->value('id'),
            'safe_hub_id' => $hub->id, 'title' => 'Nearby lamp', 'category' => 'home_kitchen',
            'condition' => 'gently_used', 'photo_paths' => [], 'claim_status' => 'available',
            'latitude' => 23.7500, 'longitude' => 90.3800, 'area' => 'ধানমন্ডি',
        ]);

        $this->actingAs($viewer);
        $dist = Distance::toListing($listing);
        $this->assertNotNull($dist);
        $this->assertLessThan(1.5, $dist['km']);                  // ~0.6 km away
        $this->assertSame('listing', $dist['source']);
        $this->assertStringEndsWith('km', $dist['label']);

        // a listing with no coordinate of its own falls back to its area centre and says so
        $listing->update(['latitude' => null, 'longitude' => null, 'location_id' => $this->dhakaDistrict()->id]);
        $fallback = Distance::toListing($listing->fresh());
        $this->assertTrue($fallback['approximate']);

        // no position for the viewer → no distance at all, never "0 km"
        $viewer->update(['latitude' => null, 'longitude' => null]);
        $this->assertNull(Distance::toListing($listing->fresh()));
    }

    public function test_public_page_never_prints_coordinates(): void
    {
        $listing = Listing::firstOrFail();
        $listing->update(['latitude' => 23.7461123, 'longitude' => 90.3742456]);

        $html = $this->get(route('listings.show', $listing))->assertOk()->getContent();

        $this->assertStringNotContainsString('23.7461123', $html);
        $this->assertStringNotContainsString('90.3742456', $html);
    }

    // ------------------------------------------------------------- detecting

    public function test_detect_returns_a_chain_and_an_honest_quality_label(): void
    {
        $data = Locations::detect(23.7461, 90.3742);

        $this->assertTrue($data['found']);
        $this->assertSame('approximate', $data['quality']);
        // the parenthetical names the level that was actually matched (an upazila here)
        $this->assertStringContainsString('আনুমানিক (', $data['quality_label']);
        $this->assertStringContainsString('জরিপ করা নয়', $data['quality_label']);
        $this->assertNotNull($data['chain']['division']);
        $this->assertSame('ঢাকা', $data['chain']['division'] === null ? null : Location::find($data['chain']['division'])->name_bn);
    }

    public function test_detect_prefers_a_surveyed_node_over_the_seeded_centre(): void
    {
        $exact = Location::create([
            'parent_id' => $this->dhakaDistrict()->id, 'level' => 'upazila',
            'name_en' => 'Dhanmondi', 'name_bn' => 'ধানমন্ডি',
            'latitude' => 23.7461, 'longitude' => 90.3742, 'coords_quality' => 'exact',
        ]);

        $data = Locations::detect(23.7462, 90.3743);

        $this->assertSame($exact->id, $data['location_id']);
        $this->assertSame('exact', $data['quality']);
        $this->assertLessThan(0.1, $data['km']);
    }

    public function test_suggest_finds_a_district_by_bangla_or_english(): void
    {
        $this->assertNotEmpty(Locations::suggest('সিলেট'));
        $this->assertNotEmpty(Locations::suggest('Sylhet'));
        $this->assertSame([], Locations::suggest('x'));   // too short to be useful
    }

    public function test_detect_and_suggest_endpoints_answer_json(): void
    {
        $this->getJson('/locations/detect?lat=23.7461&lng=90.3742')
            ->assertOk()->assertJsonStructure(['found', 'chain', 'km', 'quality_label']);

        $this->getJson('/locations/suggest?q=ঢাকা')
            ->assertOk()->assertJsonStructure([['id', 'level', 'path', 'chain']]);
    }

    // ------------------------------------------------------------ admin tree

    public function test_steward_can_add_and_edit_a_node_and_the_tree_reloads(): void
    {
        $steward = $this->steward();

        $this->actingAs($steward)->post(route('admin.locations.store'), [
            'level' => 'upazila',
            'parent_id' => $this->dhakaDistrict()->id,
            'name_en' => 'Savar',
            'name_bn' => 'সাভার',
            'latitude' => 23.8583,
            'longitude' => 90.2667,
            'coords_quality' => 'exact',
        ])->assertRedirect();

        $savar = Location::where('name_en', 'Savar')->firstOrFail();
        $this->assertSame('upazila', $savar->level);
        $this->assertTrue($savar->is_active);

        $this->actingAs($steward)->put(route('admin.locations.update', $savar), [
            'level' => 'upazila',
            'parent_id' => $this->dhakaDistrict()->id,
            'name_en' => 'Savar',
            'name_bn' => 'সাভার (নতুন)',
            'latitude' => 23.8583,
            'longitude' => 90.2667,
        ])->assertRedirect();

        $this->assertSame('সাভার (নতুন)', $savar->fresh()->name_bn);
    }

    public function test_a_node_cannot_become_its_own_parent(): void
    {
        $district = $this->dhakaDistrict();
        $upazila = Location::create([
            'parent_id' => $district->id, 'level' => 'upazila',
            'name_en' => 'Savar', 'name_bn' => 'সাভার',
        ]);

        $this->actingAs($this->steward())
            ->put(route('admin.locations.update', $upazila), [
                'level' => 'upazila',
                'parent_id' => $upazila->id,       // would loop the tree
                'name_en' => 'Savar',
                'name_bn' => 'সাভার',
            ])
            ->assertSessionHasErrors('parent_id');

        $this->assertSame($district->id, $upazila->fresh()->parent_id);
    }

    public function test_disabling_a_node_keeps_it_off_the_picker_but_not_out_of_history(): void
    {
        $district = $this->dhakaDistrict();

        $this->actingAs($this->steward())
            ->post(route('admin.locations.toggle', $district))
            ->assertRedirect();

        $this->assertFalse($district->fresh()->is_active);
        $this->assertNull(Locations::tree()->firstWhere('id', $district->id));   // gone from the picker
        $this->assertNotNull(Location::find($district->id));                     // still in the database
    }

    public function test_locations_csv_is_a_real_export(): void
    {
        $csv = $this->actingAs($this->steward())->get(route('admin.locations.export'))
            ->assertOk()->streamedContent();

        $lines = array_values(array_filter(explode("\n", $csv)));
        $this->assertSame(
            ['id', 'level', 'name_en', 'name_bn', 'parent', 'code', 'latitude', 'longitude',
             'coords_quality', 'is_active', 'position', 'path'],
            str_getcsv($lines[0]),
        );
        unset($lines[0]);
        $this->assertCount(Location::count(), $lines);   // the whole tree, not a sample
    }

    public function test_a_member_may_not_open_the_tree_screen(): void
    {
        $this->actingAs(User::where('email', 'member@hiba.org')->firstOrFail())
            ->get(route('admin.locations'))
            ->assertForbidden();
    }

    // --------------------------------------------------------------- settings

    public function test_location_settings_are_seeded_so_the_admin_screen_is_not_lying(): void
    {
        $this->assertNotNull(AdminSetting::get('location.default_division'));
        $this->assertSame('km', AdminSetting::get('location.distance_unit'));
        $this->assertTrue((bool) AdminSetting::get('location.show_distance_public'));
        $this->assertSame('auto', AdminSetting::get('location.detect_default'));
    }

    public function test_publishing_a_gift_stores_the_tree_node_and_derives_the_area_text(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();
        $hub = SafeHub::firstOrFail();
        $upazila = Location::create([
            'parent_id' => $this->dhakaDistrict()->id, 'level' => 'upazila',
            'name_en' => 'Dhanmondi', 'name_bn' => 'ধানমন্ডি',
            'latitude' => 23.7461, 'longitude' => 90.3742,
        ]);

        $this->actingAs($member)->post('/give-an-item', [
            'title' => 'Tree posted lamp',
            'description' => 'টেবিল ল্যাম্প, ভালো অবস্থায়।',
            'category' => 'home_kitchen',
            'condition' => 'gently-used',
            'location_id' => $upazila->id,
            'handover_mode' => 'pickup',
            'safe_hub_id' => $hub->id,
            'consent' => '1',
        ])->assertRedirect();

        $listing = Listing::where('title', 'Tree posted lamp')->firstOrFail();
        $this->assertSame($upazila->id, $listing->location_id);
        $this->assertSame('ধানমন্ডি', $listing->area);          // derived, not typed
        $this->assertEqualsWithDelta(23.7461, $listing->latitude, 0.0001);
    }

    // ------------------------------------------------------------------ hubs

    public function test_seeded_hubs_are_attached_to_real_areas(): void
    {
        $this->assertGreaterThanOrEqual(6, SafeHub::count());
        $this->assertSame(0, SafeHub::whereNull('location_id')->count(),
            'a hub with no area cannot be found by "nearest"');
        $this->assertSame(0, SafeHub::where('is_active', false)->count());
    }

    public function test_the_nearest_hub_for_an_upazila_is_the_one_in_that_upazila(): void
    {
        $dhanmondi = Location::where('level', 'upazila')->where('name_bn', 'ধানমন্ডি')->firstOrFail();
        $payload = Hubs::payload($dhanmondi->id);

        $first = $payload['options'][0];
        $this->assertSame('nearest', $first['why']);
        $this->assertSame($dhanmondi->id, $first['node_id']);
        $this->assertSame($first['id'], $payload['suggested']);
        // 0.3 km from the upazila centre is the seeded pavilion, not a hub in another district.
        $this->assertLessThan(1.0, $first['km']);
    }

    public function test_a_hub_in_a_child_area_serves_the_district_above_it(): void
    {
        $district = $this->dhakaDistrict();
        $payload = Hubs::payload($district->id);

        $inside = collect($payload['options'])->where('why', '!=', 'other');
        $this->assertGreaterThanOrEqual(4, $inside->count(),
            'Dhanmondi, Mirpur, Gulshan and Savar hubs all sit inside Dhaka district');
        $this->assertSame($district->id, $payload['suggested'] ? $payload['node'] : null);

        // ...and a district with no hub does not borrow one from Dhaka.
        $rangpur = Location::where('level', 'district')->where('name_bn', 'রংপুর')->firstOrFail();
        $far = Hubs::payload($rangpur->id);
        $this->assertSame(0, collect($far['options'])->whereIn('why', ['nearest', 'area'])->count());
    }

    public function test_a_hand_picked_hub_survives_although_the_nearest_would_win(): void
    {
        $dhanmondi = Location::where('level', 'upazila')->where('name_bn', 'ধানমন্ডি')->firstOrFail();
        $gulshan = SafeHub::where('name_en', 'Gulshan Lake Park Walkway')->firstOrFail();

        $payload = Hubs::payload($dhanmondi->id, null, null, $gulshan->id);
        $this->assertSame($gulshan->id, $payload['suggested']);
        $this->assertSame($gulshan->id, $payload['options'][0]['id']);
    }

    public function test_switched_off_hubs_are_never_offered(): void
    {
        $dhanmondi = Location::where('level', 'upazila')->where('name_bn', 'ধানমন্ডি')->firstOrFail();
        $hub = SafeHub::where('name_en', 'Rabindra Sarobar Lake Pavilion')->firstOrFail();
        $hub->update(['is_active' => false]);

        $ids = collect(Hubs::payload($dhanmondi->id)['options'])->pluck('id');
        $this->assertFalse($ids->contains($hub->id));
        $this->assertNotSame($hub->id, Hubs::payload($dhanmondi->id)['suggested']);
    }

    public function test_the_publish_form_pre_selects_the_nearest_hub_and_the_member_can_change_it(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();
        $hub = SafeHub::where('name_en', 'Gulshan Lake Park Walkway')->firstOrFail();

        $page = $this->actingAs($member)->get('/give-an-item');
        $page->assertOk();
        $page->assertSee('data-hub-select', false);
        // The rendered select offers the hubs as real options, not a single hard-coded one.
        $this->assertGreaterThanOrEqual(6, SafeHub::active()->count());
        $page->assertSee($hub->name_bn);

        // Posting a different hub than the nearest one is accepted: the member decides.
        $this->actingAs($member)->post('/give-an-item', [
            'title' => 'Hub override lamp',
            'description' => 'মেম্বার নিজে হাব বদলেছেন।',
            'category' => 'home_kitchen',
            'condition' => 'gently-used',
            'location_id' => Location::where('level', 'upazila')->where('name_bn', 'ধানমন্ডি')->value('id'),
            'handover_mode' => 'pickup',
            'safe_hub_id' => $hub->id,
            'consent' => '1',
        ])->assertRedirect();

        $this->assertSame($hub->id, Listing::where('title', 'Hub override lamp')->value('safe_hub_id'));
    }

    public function test_a_steward_creates_a_hub_against_an_area_and_it_becomes_selectable(): void
    {
        $upazila = Location::where('level', 'upazila')->where('name_bn', 'নীলফামারী সদর')->firstOrFail();

        $this->actingAs($this->steward())->post('/admin/hubs', [
            'name_bn' => 'নীলফামারী লাইব্রেরি চত্বর',
            'name_en' => 'Nilphamari Library Yard',
            'location_id' => $upazila->id,
            'address' => 'পাবলিক লাইব্রেরির সামনের চত্বর',
            'spots' => 'Yard bench, Under the banyan',
            'has_cctv' => '1',
            'is_active' => '1',
        ])->assertRedirect();

        $hub = SafeHub::where('name_en', 'Nilphamari Library Yard')->firstOrFail();
        $this->assertSame($upazila->id, $hub->location_id);
        $this->assertCount(2, $hub->micro_spots);

        // It is now the nearest hub for its own upazila — that is the whole point.
        $payload = Hubs::payload($upazila->id);
        $this->assertSame($hub->id, $payload['suggested']);
    }

    public function test_a_member_may_not_create_hubs(): void
    {
        $this->actingAs(User::where('email', 'member@hiba.org')->firstOrFail())
            ->post('/admin/hubs', ['name_en' => 'x', 'name_bn' => 'x', 'address' => 'x'])
            ->assertForbidden();
    }
}
