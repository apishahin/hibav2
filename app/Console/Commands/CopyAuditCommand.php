<?php

namespace App\Console\Commands;

use App\Support\CopyAudit;
use Illuminate\Console\Command;

/**
 * ধাপ A1 — the copy audit, runnable by hand.
 *
 *   php artisan copy:audit            list what is there, worst file first
 *   php artisan copy:audit --write    rewrite the baseline after a deliberate change
 *
 * The second form is the one that matters. The test fails when the count goes up; the fix is
 * either to move the string through UiStrings, or — when the English really is intended, and
 * there is a reason — to accept it here, in the same commit, where the reviewer can see it.
 */
class CopyAuditCommand extends Command
{
    protected $signature = 'copy:audit {--write : rewrite tests/Fixtures/copy-audit-baseline.json}
                                        {--file= : only show this template}';

    protected $description = 'Find English copy written into templates instead of UiStrings';

    /**
     * Match `--file` however it was typed.
     *
     * The option used to demand the exact key (`resources/views/...`), which is easy to get
     * slightly wrong on Windows — one backslash and you get "nothing found" while the file is
     * full of findings. So an exact key wins, then a key ending in what was typed, then the
     * first key that contains it.
     *
     * @param  array<string, list<array{line:int, text:string}>>  $findings
     * @return array<string, list<array{line:int, text:string}>>
     */
    protected function filterToOneFile(array $findings, string $needle): array
    {
        $needle = ltrim(str_replace('\\', '/', trim($needle)), '/');
        if ($needle === '') {
            return $findings;
        }

        if (isset($findings[$needle])) {
            return [$needle => $findings[$needle]];
        }

        foreach ([fn ($k) => str_ends_with($k, '/'.$needle), fn ($k) => str_ends_with($k, $needle)] as $test) {
            foreach ($findings as $key => $items) {
                if ($test($key)) {
                    return [$key => $items];
                }
            }
        }

        foreach ($findings as $key => $items) {
            if (str_contains($key, $needle)) {
                return [$key => $items];
            }
        }

        return [];
    }

    public function handle(): int
    {
        $audit = new CopyAudit();
        $findings = $audit->scan();

        if ($only = $this->option('file')) {
            $findings = $this->filterToOneFile($findings, $only);

            if ($findings === []) {
                $this->warn("nothing found in {$only}");
                $this->line('Try the end of the path, e.g. --file=listings/create.blade.php');
                $this->line('or run without --file to see the whole list.');

                return self::SUCCESS;
            }
        }

        $total = array_sum(array_map('count', $findings));

        if ($this->option('write')) {
            $path = base_path('tests/Fixtures/copy-audit-baseline.json');

            $out = [
                '_note' => 'ধাপ A1 baseline — English copy written into templates instead of UiStrings. '
                    .'The count may only go DOWN. To allow a deliberate new English string, add the file '
                    .'(or the exact sentence) here in the same commit that adds it. '
                    .'_allowed is the number of findings the test tolerates — it is exact on purpose: '
                    .'a percentage would let one new sentence per commit through unnoticed.',
                '_allowed' => $total,
            ];

            foreach ($findings as $file => $items) {
                $out[$file] = array_map(fn ($i) => $i['text'], $items);
            }

            file_put_contents($path, json_encode(
                $out,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ).PHP_EOL);

            $this->info("baseline written: {$total} findings in ".count($findings).' files');

            return self::SUCCESS;
        }

        uasort($findings, fn ($a, $b) => count($b) <=> count($a));

        foreach ($findings as $file => $items) {
            $this->line(sprintf('%4d  %s', count($items), $file));
        }

        $this->newLine();
        $this->line("total: {$total} findings in ".count($findings).' files');

        return self::SUCCESS;
    }
}
