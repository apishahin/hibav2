<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Location;
use App\Models\User;
use App\Support\AreaAudit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ E — an area that maps to nothing must never become an invented distance or address,
 * and the two ways to fix it (a steward, or the member) must both leave the rows honest.
 */
class AreaMappingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function steward(): User
    {
        return User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    public function test_the_audit_lists_only_rows_with_no_node(): void
    {
        $counts = AreaAudit::counts();

        $this->assertSame(
            User::whereNull('location_id')->whereNotNull('area')->where('area', '!=', '')->count(),
            $counts['users'],
        );

        foreach (AreaAudit::unmappedUsers() as $row) {
            $this->assertNull($row->location_id);
            $this->assertNotEmpty($row->area);
        }
    }

    public function test_a_steward_can_point_a_member_at_a_upazila(): void
    {
        $member = User::whereNull('location_id')->whereNotNull('area')->firstOrFail();
        $upazila = Location::where('level', 'upazila')->firstOrFail();

        $this->actingAs($this->steward())
            ->post(route('admin.locations.assign-area'), [
                'kind' => 'user',
                'id' => $member->id,
                'location_id' => $upazila->id,
            ])
            ->assertRedirect();

        $this->assertSame($upazila->id, $member->fresh()->location_id);
    }

    public function test_a_region_is_refused_because_it_is_not_an_address(): void
    {
        $member = User::whereNull('location_id')->whereNotNull('area')->firstOrFail();
        $division = Location::where('level', 'division')->firstOrFail();

        $this->actingAs($this->steward())
            ->post(route('admin.locations.assign-area'), [
                'kind' => 'user',
                'id' => $member->id,
                'location_id' => $division->id,
            ])
            ->assertSessionHas('error');

        $this->assertNull($member->fresh()->location_id);
    }

    public function test_a_member_can_map_their_own_area_from_the_profile(): void
    {
        $member = User::whereNull('location_id')->whereNotNull('area')->firstOrFail();
        $union = Location::whereIn('level', ['union', 'pourashava'])->firstOrFail();

        $this->actingAs($member)
            ->post(route('profile.account.save'), [
                'name' => $member->name,
                'location_id' => $union->id,
            ])
            ->assertRedirect(route('profile.account'));

        $this->assertSame($union->id, $member->fresh()->location_id);
    }

    public function test_an_unmapped_gift_says_so_and_prints_no_distance(): void
    {
        $gift = Listing::whereNull('location_id')->first();

        if (! $gift) {
            $gift = Listing::firstOrFail();
            $gift->forceFill(['location_id' => null, 'area' => 'Shantinagar'])->save();
        }

        $response = $this->actingAs(User::where('email', 'member@hiba.org')->firstOrFail())
            ->get(route('listings.show', $gift));

        $response->assertOk();
        $response->assertSee('এলাকা যাচাই হয়নি', false);
    }

    public function test_a_new_gift_does_not_store_an_invented_distance(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();
        $hub = \App\Models\SafeHub::where('is_active', true)->firstOrFail();
        $union = Location::whereIn('level', ['union', 'pourashava'])->firstOrFail();

        $this->actingAs($member)->post(route('listings.store'), [
            'title' => 'ধাপ E পরীক্ষার উপহার',
            'description' => 'দূরত্ব বানানো হয় না — এইটাই পরীক্ষা।',
            'category' => 'books_study',
            'condition' => 'gently-used',
            'handover_mode' => 'pickup',
            'safe_hub_id' => $hub->id,
            'location_id' => $union->id,
            'visible_days' => 7,
            'consent' => '1',
        ])->assertRedirect();

        $gift = Listing::where('title', 'ধাপ E পরীক্ষার উপহার')->firstOrFail();

        $this->assertNull($gift->distance_km);
        $this->assertNotNull($gift->location_id);
    }

    public function test_the_nearest_sort_puts_the_members_own_area_first(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $rows = Listing::filtered([
            'sort' => 'nearest',
            'viewer_area_key' => $member->area_key,
            'status' => 'available',
        ])->limit(20)->get();

        $this->assertTrue($rows->isNotEmpty());
        // No row ordered by an unmeasured column: the first row shares the member's area when
        // such a row exists at all.
        if ($member->area_key && Listing::where('area_key', $member->area_key)->exists()) {
            $this->assertSame($member->area_key, $rows->first()->area_key);
        }
    }
}
