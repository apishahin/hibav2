<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CopyAudit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ধাপ A1 — the language switch, and the copy that ignores it.
 *
 * Two separate promises, so two separate sets of assertions:
 *
 *   · the EN | বাংলা pill must exist and be reachable at every width a person actually uses.
 *     It was `hidden min-[1440px]:flex` — invisible on a 1280 or 1366 laptop, and with no
 *     alternative between `lg` (where the bottom bar disappears) and `xl` (where the nav links
 *     appear). That is the bug the steward photographed.
 *
 *   · English written straight into a template never reaches the steward's string editor and
 *     never changes with the language. This test does not demand a translation — it demands the
 *     number does not grow. `tests/Fixtures/copy-audit-baseline.json` is the allowance.
 */
class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    // ---------------------------------------------------------------- the switch itself

    public function test_the_switch_is_in_the_header_and_not_hidden_below_a_laptop(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('data-language-selector', $html, 'the pill must be on the page');

        // The threshold that caused the bug: anything below 1440 hid the pill.
        $this->assertStringNotContainsString('min-[1440px]:flex', $html, 'the pill must not require a 1440px screen');

        // It must be a plain two-link switch — no script needed to change language.
        $this->assertStringContainsString('href="'.route('locale.switch', 'en').'"', $html);
        $this->assertStringContainsString('href="'.route('locale.switch', 'bn').'"', $html);
    }

    public function test_the_switch_says_which_language_is_current(): void
    {
        $html = $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()->getContent();

        // aria-current, not colour alone — a screen reader has to know too.
        $this->assertMatchesRegularExpression('/href="[^"]*locale\/bn"[^>]*aria-current="true"/s', $html);
    }

    public function test_switching_language_returns_the_member_to_the_page_they_were_reading(): void
    {
        $response = $this->from(route('safety.index'))->get(route('locale.switch', 'bn'));

        $response->assertRedirect(route('safety.index'));
        $this->assertSame('bn', session('locale'));
    }

    public function test_a_member_s_language_follows_them_between_devices(): void
    {
        $member = User::where('email', 'member@hiba.org')->firstOrFail();

        $this->actingAs($member)->get(route('locale.switch', 'bn'))->assertRedirect();

        // The session copy makes it instant; the column makes it stick on the next device.
        $this->assertSame('bn', $member->fresh()->locale);
    }

    // ---------------------------------------------------------------- the copy audit

    public function test_the_audit_finds_english_written_into_a_template(): void
    {
        $audit = new CopyAudit();

        $found = $audit->scanText(<<<'BLADE'
<div class="p-space-md">
    <h2>Supported Handover Methods</h2>
    <p>{{ $dynamic }}</p>
    <p>@foreach($items as $item) $item @endforeach</p>
    <input placeholder="Search listings, reports"/>
    <span>PIN</span>
</div>
BLADE);

        $texts = array_column($found, 'text');

        $this->assertContains('Supported Handover Methods', $texts);
        $this->assertContains('Search listings, reports', $texts, 'a placeholder is read by a person');

        // Code, echoes and brand words must not be reported.
        $this->assertEmpty(array_filter($texts, fn ($t) => str_contains($t, 'foreach')), 'blade directives are not copy');
        $this->assertEmpty(array_filter($texts, fn ($t) => str_contains($t, 'dynamic')), '{{ }} output is not copy');
    }

    public function test_the_audit_does_not_report_bangla_or_single_labels(): void
    {
        $found = (new CopyAudit())->scanText('<p>আপনার উপহার প্রস্তুত</p><span>Give</span><span>Browse /* try */</span>');

        $this->assertSame([], $found, 'Bangla text and one-word labels are fine');
    }

    public function test_no_new_english_copy_has_been_written_into_a_template(): void
    {
        $baseline = json_decode(file_get_contents(base_path('tests/Fixtures/copy-audit-baseline.json')), true);

        $allowed = (int) ($baseline['_allowed'] ?? 0);
        unset($baseline['_note'], $baseline['_allowed']);

        $findings = (new CopyAudit())->scan();
        $total = array_sum(array_map('count', $findings));

        // Grouped so a failure names the files that grew, not just a total.
        $grew = [];
        foreach ($findings as $file => $items) {
            $was = count($baseline[$file] ?? []);
            if (count($items) > $was) {
                $grew[] = $file.' (+'.(count($items) - $was).')';
            }
        }

        $this->assertLessThanOrEqual(
            $allowed,
            $total,
            "English copy baked into templates went UP to {$total} (allowed {$allowed}).\n"
            .'Either move it through UiStrings, or add it to tests/Fixtures/copy-audit-baseline.json in this commit.'
            .($grew === [] ? '' : "\nFiles that grew:\n  - ".implode("\n  - ", $grew))
        );
    }

    public function test_a_windows_path_produces_the_same_key_as_a_linux_one(): void
    {
        // This project is run on Windows, where the walker hands back
        // F:\xampp\htdocs\hibav2\resources\views\... — and the key used to keep the backslashes.
        // So `copy:audit --file=resources/views/...` matched nothing on the one machine that
        // matters, while every count stayed correct, because the patterns never look at a
        // separator. Only the key was broken; only the key catches it.
        //
        // The paths below deliberately do not exist here: scan() is fed Windows paths so that the
        // real key-building code runs, not a helper called by hand with tidy input.
        $windows = (new CopyAudit())->scan('F:\xampp\htdocs\hibav2', [
            'F:\xampp\htdocs\hibav2\resources\views\pages\listings\create.blade.php'
                => '<h2>Supported Handover Methods</h2>',
        ]);

        $linux = (new CopyAudit())->scan('/var/www/hibav2', [
            '/var/www/hibav2/resources/views/pages/listings/create.blade.php'
                => '<h2>Supported Handover Methods</h2>',
        ]);

        $this->assertSame(['resources/views/pages/listings/create.blade.php'], array_keys($windows));
        $this->assertSame(array_keys($windows), array_keys($linux), 'both platforms must key the same file identically');
    }

    public function test_the_file_option_finds_a_file_however_the_path_was_typed(): void
    {
        $target = 'resources/views/pages/listings/create.blade.php';

        // Exactly the key, the tail of it, and a fragment — all three must find the same file.
        foreach ([$target, 'listings/create.blade.php', 'create.blade.php'] as $typed) {
            $this->artisan('copy:audit', ['--file' => $typed])
                ->expectsOutputToContain($target)
                ->assertSuccessful();
        }

        $this->artisan('copy:audit', ['--file' => 'no-such-file.blade.php'])
            ->expectsOutputToContain('nothing found')
            ->assertSuccessful();
    }

    public function test_the_baseline_can_be_regenerated_so_the_next_step_can_lower_it(): void
    {
        // A guard on the guard: if the fixture is unreadable or empty, the test above would pass
        // trivially and stop protecting anything.
        $baseline = json_decode(file_get_contents(base_path('tests/Fixtures/copy-audit-baseline.json')), true);

        $this->assertIsArray($baseline);
        $this->assertGreaterThan(0, (int) ($baseline['_allowed'] ?? 0));
        $this->assertGreaterThan(50, count($baseline), 'the baseline must list the files it covers');
    }
}
