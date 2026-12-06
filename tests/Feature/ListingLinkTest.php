<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ I — every link the admin screen offers must actually open the gift.
 *
 * The bug the user photographed: /admin/listings-queue passed `$listing->slug` into
 * route('listings.show'), but that route binds on the id, so nearly every "open" icon
 * landed on a 404. This file pins the fix down from both ends: the admin row links, and
 * the public route accepting either form.
 */
class ListingLinkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    public function test_a_gift_opens_by_id(): void
    {
        $listing = Listing::whereNotNull('published_at')->firstOrFail();

        $this->get(route('listings.show', $listing))->assertOk();
        $this->get('/listings/'.$listing->id)->assertOk();
    }

    public function test_a_gift_also_opens_by_its_slug(): void
    {
        $listing = Listing::whereNotNull('published_at')->firstOrFail();

        // Old links (the admin queue used to emit these) and anything shared by hand.
        // Assert the same bytes as the id route returns — that is the strongest form of
        // "same page" and avoids escaping/canonical-URL surprises.
        $byId = $this->get('/listings/'.$listing->id)->assertOk()->getContent();
        $bySlug = $this->get('/listings/'.$listing->slug)->assertOk()->getContent();

        $this->assertSame($byId, $bySlug);
    }

    public function test_an_unknown_slug_shows_the_friendly_page_not_a_crash(): void
    {
        $this->get('/listings/hb-does-not-exist')
            ->assertNotFound()
            ->assertSee('পৃষ্ঠাটি পাওয়া যায় নি', false);
    }

    public function test_every_row_in_the_admin_queue_links_to_a_page_that_opens(): void
    {
        $admin = User::whereIn('role', ['steward', 'admin', 'super_admin'])->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.listings'));
        $response->assertOk();

        $html = $response->getContent();
        preg_match_all('#href="([^"]*/listings/[^"]*)"#', $html, $m);
        $links = array_unique($m[1]);
        $this->assertNotEmpty($links, 'the queue should offer links at all');

        foreach ($links as $href) {
            $path = parse_url($href, PHP_URL_PATH);
            if (str_contains($path, '/edit') || str_contains($path, '/schedule')) {
                continue;                       // those are member routes, not the public page
            }
            $this->get($path)->assertOk();
        }
    }

    public function test_the_mobile_admin_card_links_the_same_way(): void
    {
        $admin = User::whereIn('role', ['steward', 'admin', 'super_admin'])->firstOrFail();
        $path = '/admin/listings-queue';
        $html = $this->actingAs($admin)->get($path)->assertOk()->getContent();

        // No slug-shaped public links anywhere in the queue.
        $this->assertDoesNotMatchRegularExpression('#/listings/hb-\d+-\d+"#', $html);
    }
}
