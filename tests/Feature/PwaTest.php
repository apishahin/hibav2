<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Models\User;
use App\Support\Pwa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * ধাপ P — the installable web app.
 *
 * What is worth asserting here is not "a file exists". It is that the four surfaces a browser
 * and a reader depend on agree:
 *
 *   · the manifest is valid JSON with the MIME type Chrome requires, and every icon URL it
 *     advertises actually resolves (a 404 icon is the most common way a PWA silently stops
 *     being installable);
 *   · the worker never caches a request that changes data, and never touches a private path —
 *     a cached `/admin` or a replayed POST would be a real bug, not a nicety;
 *   · a steward can change the icon and the name without editing a file, and a too-small image
 *     is refused instead of being upscaled into a blur;
 *   · the offline page is cached at install time, so it must not depend on the database.
 */
class PwaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        Cache::flush();
        AdminSetting::forgetMemo();
    }

    // ------------------------------------------------------------------ the manifest

    public function test_the_manifest_is_served_with_the_type_a_browser_requires(): void
    {
        $response = $this->get('/manifest.webmanifest');

        $response->assertOk();
        $this->assertStringContainsString('application/manifest+json', $response->headers->get('Content-Type'));
    }

    public function test_the_manifest_carries_what_makes_an_app_installable(): void
    {
        $manifest = $this->get('/manifest.webmanifest')->json();

        // The four fields a browser refuses to install without.
        $this->assertNotEmpty($manifest['name']);
        $this->assertNotEmpty($manifest['short_name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertNotEmpty($manifest['icons']);

        // A start URL that leaves the scope would install an app that cannot open itself.
        $this->assertStringStartsWith('/', $manifest['start_url']);
    }

    public function test_every_advertised_icon_actually_resolves(): void
    {
        $manifest = $this->get('/manifest.webmanifest')->json();

        foreach ($manifest['icons'] as $icon) {
            $path = parse_url($icon['src'], PHP_URL_PATH);
            // A 404 icon is the quietest way an app stops being installable: the manifest still
            // parses, the install prompt just never appears. Checked on disk because the test
            // client does not serve static files.
            $relative = ltrim($path, '/');
            $onDisk = str_starts_with($relative, 'storage/')
                ? storage_path('app/public/'.substr($relative, strlen('storage/')))
                : public_path($relative);

            $this->assertFileExists($onDisk, "the manifest advertises {$path}, which does not exist");
        }
    }

    public function test_the_manifest_uses_paths_not_absolute_hosts_so_an_upload_works_anywhere(): void
    {
        $manifest = $this->get('/manifest.webmanifest')->json();

        foreach ($manifest['icons'] as $icon) {
            // An absolute URL baked from APP_URL would pin the installed app to whatever host
            // happened to be configured at save time.
            $this->assertStringStartsWith('/', $icon['src'], 'icon src must be a path, not a host');
        }
    }

    public function test_the_short_name_stays_inside_what_a_launcher_prints(): void
    {
        $manifest = $this->get('/manifest.webmanifest')->json();

        // Android truncates around 12 characters, so the manifest is not allowed to promise more.
        $this->assertLessThanOrEqual(12, mb_strlen($manifest['short_name']));
    }

    public function test_the_installed_app_speaks_the_readers_language(): void
    {
        $bn = $this->withSession(['locale' => 'bn'])->get('/manifest.webmanifest')->json();
        $this->assertSame('bn-BD', $bn['lang']);
        $this->assertStringContainsString('হীবা', $bn['name']);
        $this->assertStringContainsString('lang=bn', $bn['start_url']);

        $en = $this->withSession(['locale' => 'en'])->get('/manifest.webmanifest')->json();
        $this->assertSame('en', $en['lang']);
        $this->assertStringContainsString('lang=en', $en['start_url']);
    }

    // ------------------------------------------------------------------ the worker

    public function test_the_worker_is_served_from_the_root_so_its_scope_can_cover_the_site(): void
    {
        $response = $this->get('/sw.js');

        $response->assertOk();
        // A worker served from /js/sw.js could only control /js/ — the whole app needs it.
        $this->assertStringContainsString('javascript', $response->headers->get('Content-Type'));

        // Browsers hold a worker for up to 24h; serving it through a route is what lets a fix
        // reach an installed phone the same day instead of the next one.
        $this->assertStringContainsString('no-cache', (string) $response->headers->get('Cache-Control'));
    }

    public function test_the_worker_names_its_own_version_so_an_old_copy_can_be_identified(): void
    {
        $this->assertStringContainsString("VERSION = '".Pwa::SW_VERSION."'", $this->get('/sw.js')->getContent());
    }

    public function test_the_worker_refuses_to_cache_anything_that_changes_data_or_is_private(): void
    {
        $worker = $this->get('/sw.js')->getContent();

        // The guard itself: only GET, only our origin.
        $this->assertStringContainsString("request.method !== 'GET'", $worker);

        // And the never-cache list must name the private paths, not just intend to.
        foreach (['/admin', '/login', '/logout', '/api/', '/sanctum/', '/locale/', '/storage/'] as $path) {
            $this->assertStringContainsString($path, $worker, "the worker must never cache {$path}");
        }
    }

    public function test_the_worker_falls_back_to_a_real_page_when_the_network_is_gone(): void
    {
        $worker = $this->get('/sw.js')->getContent();

        $this->assertStringContainsString("caches.match('/offline')", $worker);
        $this->assertStringContainsString("skipWaiting", $worker, 'a new version must be able to take over');
    }

    // ------------------------------------------------------------------ the offline page

    public function test_the_offline_page_opens_for_a_guest_and_says_what_works(): void
    {
        $html = $this->get('/offline')->assertOk()->getContent();

        $this->assertStringContainsString('ইন্টারনেট সংযোগ নেই', $html);
        // Honest about the limit rather than implying everything works offline.
        $this->assertStringContainsString('যা এখনো কাজ করে', $html);
        $this->assertStringContainsString('আবার চেষ্টা করুন', $html);
    }

    public function test_the_offline_page_does_not_need_the_database(): void
    {
        // It is cached at install time, so it has to render on a machine with no data at all.
        AdminSetting::query()->delete();
        AdminSetting::forgetMemo();
        Cache::flush();

        $this->get('/offline')->assertOk();
    }

    public function test_a_normal_page_carries_the_tags_an_installable_app_needs(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('rel="manifest"', $html);
        $this->assertStringContainsString('/manifest.webmanifest', $html);
        $this->assertStringContainsString('name="theme-color"', $html);
        $this->assertStringContainsString('apple-mobile-web-app-capable', $html);
        $this->assertStringContainsString("navigator.serviceWorker.register('/sw.js'", $html);
    }

    // ------------------------------------------------------------------ the steward's controls

    public function test_a_steward_can_change_the_name_and_colours(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        $this->actingAs($steward)->post(route('admin.branding.pwa'), [
            'name_bn' => 'হীবা বাংলাদেশ',
            'name_en' => 'Hiba Bangladesh',
            'theme_color' => '#123456',
            'background_color' => '#ABCDEF',
        ])->assertRedirect(route('admin.branding'));

        AdminSetting::forgetMemo();
        Cache::flush();

        $manifest = $this->withSession(['locale' => 'bn'])->get('/manifest.webmanifest')->json();
        $this->assertStringContainsString('হীবা বাংলাদেশ', $manifest['name']);
        $this->assertSame('#123456', $manifest['theme_color']);
        $this->assertSame('#ABCDEF', $manifest['background_color']);
    }

    public function test_a_steward_can_replace_the_home_screen_icon(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        // A real 512×512 PNG, generated here so the test does not depend on a fixture file.
        $png = UploadedFile::fake()->image('icon.png', 512, 512);

        $this->actingAs($steward)->post(route('admin.branding.icon'), ['icon' => $png])
            ->assertRedirect(route('admin.branding'));

        AdminSetting::forgetMemo();
        Cache::flush();

        $saved = AdminSetting::get('pwa', []);
        $this->assertNotEmpty($saved['icon_path'] ?? null, 'the icon path is stored');
        $this->assertStringContainsString('/pwa/', Pwa::iconPath());
    }

    public function test_a_too_small_icon_is_refused_rather_than_upscaled(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        $this->actingAs($steward)
            ->post(route('admin.branding.icon'), ['icon' => UploadedFile::fake()->image('tiny.png', 64, 64)])
            ->assertSessionHasErrors('icon');

        $this->assertNull(AdminSetting::get('pwa')['icon_path'] ?? null, 'a bad upload must not replace a good icon');
    }

    public function test_a_non_square_icon_is_refused(): void
    {
        $steward = User::where('email', 'steward@hiba.org')->firstOrFail();

        $this->actingAs($steward)
            ->post(route('admin.branding.icon'), ['icon' => UploadedFile::fake()->image('wide.png', 800, 400)])
            ->assertSessionHasErrors('icon');
    }

    public function test_only_a_steward_can_reach_the_controls(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->actingAs($member)
            ->post(route('admin.branding.icon'), ['icon' => UploadedFile::fake()->image('i.png', 512, 512)])
            ->assertForbidden();

        $this->actingAs($member)
            ->post(route('admin.branding.pwa'), [
                'name_bn' => 'x', 'name_en' => 'x',
                'theme_color' => '#000000', 'background_color' => '#ffffff',
            ])
            ->assertForbidden();
    }
}
