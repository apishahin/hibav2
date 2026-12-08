<?php

namespace Tests\Feature;

use App\Models\Campaign;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A2 — the links a steward clicks inside the panel.
 *
 * The panel is the place where a bug costs the most: a steward who cannot open a campaign cannot
 * check what a donor sees, and there is no second way in. So these tests click the things the
 * panel actually offers, rather than asserting that a page renders.
 *
 * The first test is here because it was a real 404 in the shipped build: the admin's
 * "open the public page" link hands over a *slug*, and route-model binding only understands the
 * primary key. Same shape of bug as the listing page in ধাপ G2.
 */
class AdminLinksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function steward(): \App\Models\User
    {
        return \App\Models\User::where('email', 'steward@hiba.org')->firstOrFail();
    }

    // ------------------------------------------------------------------ the public page a steward checks

    public function test_the_admin_campaign_link_opens_instead_of_404ing(): void
    {
        $campaign = Campaign::firstOrFail();

        // What the panel renders.
        $this->get(route('campaigns.show', $campaign->slug))->assertOk();

        // And what anything holding an id renders — both must work, so no old link breaks.
        $this->get(route('campaigns.show', $campaign->id))->assertOk();
    }

    public function test_every_public_campaign_link_on_the_admin_screen_resolves(): void
    {
        $html = $this->actingAs($this->steward())
            ->get(route('admin.campaigns'))
            ->assertOk()
            ->getContent();

        preg_match_all('~href="[^"]*/campaigns/([A-Za-z0-9\-]+)"~', $html, $m);

        $this->assertNotEmpty($m[1], 'the campaigns screen must offer at least one public link');

        foreach (array_unique($m[1]) as $key) {
            $this->get('/campaigns/'.$key)->assertOk();
        }
    }

    public function test_a_campaign_slug_that_does_not_exist_is_a_clean_404(): void
    {
        // Not a 500, and not the index page pretending the drive exists.
        $this->get('/campaigns/no-such-drive')->assertNotFound();
    }

    // ------------------------------------------------------------------ the panel's own pages

    public function test_every_sidebar_link_in_the_admin_panel_opens(): void
    {
        $html = $this->actingAs($this->steward())->get(route('admin.dashboard'))->assertOk()->getContent();

        preg_match_all('~href="(https?://[^"]*)?(/admin[^"#]*)"~', $html, $m);
        $paths = array_values(array_unique($m[2]));

        $this->assertGreaterThan(10, count($paths), 'the sidebar should offer the whole panel');

        $broken = [];
        foreach ($paths as $path) {
            $status = $this->get($path)->getStatusCode();
            if ($status >= 400) {
                $broken[$path] = $status;
            }
        }

        $this->assertSame([], $broken, 'sidebar links that do not open: '.json_encode($broken));
    }
}
