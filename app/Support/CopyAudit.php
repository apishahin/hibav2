<?php

namespace App\Support;

/**
 * ধাপ A1 — finds English copy baked into a template instead of going through UiStrings.
 *
 * Why this exists: the site is bilingual, and a string written straight into a blade file is
 * invisible to the steward's "edit any interface string" screen (ধাপ O) *and* does not change
 * when a member switches language. The give-a-gift page is the clearest example — its headings
 * read "Supported Handover Methods" and "In-Person Public Hub Pickup" in the middle of a Bangla
 * page, and no one can change them without a developer.
 *
 * This is a *finder*, not a fixer. It cannot know whether a given sentence is deliberate, so it
 * reports and compares against a baseline: the count may go down freely, and may only go up when
 * someone edits the baseline file on purpose.
 */
class CopyAudit
{
    /** Words that are the same in both languages, and stay English on a Bangla page. */
    public const KEEP = [
        'Hiba', 'PIN', 'OTP', 'SMS', 'API', 'WCAG', 'GPS', 'ID', 'FAQ', 'QR', 'app', 'SMTP', 'R2',
    ];

    /**
     * The template roots that matter: everything a member or a steward can see.
     *
     * `resources/pwa` (the service worker) is deliberately out: its only member-facing string is
     * the one-line fallback used when even the offline page cannot be cached, and the rest of the
     * file is documentation for whoever maintains it — auditing it would drown the real findings.
     */
    public const PATHS = ['resources/views'];

    /**
     * Every finding, grouped by file key.
     *
     * `$files` exists so a test can hand in paths that do not exist on this machine — which is
     * the only way to test the Windows key path from a Linux CI box. When it is null the real
     * template folders are walked.
     *
     * @param  array<string, string>|null  $files  absolute path => source
     * @return array<string, list<array{line:int, text:string}>>
     */
    public function scan(?string $root = null, ?array $files = null): array
    {
        $root ??= base_path();
        $findings = [];

        foreach ($this->sources($root, $files) as $path => $source) {
            $relative = self::relativeKey($root, $path);
            $found = $this->scanText($source);

            if ($found !== []) {
                $findings[$relative] = $found;
            }
        }

        ksort($findings);

        return $findings;
    }

    /**
     * The templates to scan: the given list, or every blade file under PATHS.
     *
     * @param  array<string, string>|null  $files
     * @return array<string, string> absolute path => source
     */
    protected function sources(string $root, ?array $files): array
    {
        if ($files !== null) {
            return $files;
        }

        $sources = [];

        foreach (self::PATHS as $dir) {
            $base = $root.'/'.$dir;
            if (! is_dir($base)) {
                continue;
            }

            $walk = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($walk as $file) {
                if ($file->isFile() && preg_match('/\.(blade\.php|js)$/', $file->getFilename())) {
                    $sources[$file->getPathname()] = file_get_contents($file->getPathname());
                }
            }
        }

        return $sources;
    }

    /**
     * A file's key in the report: always `resources/views/...`, forward slashes, on every OS.
     *
     * This looks pedantic and is not. On Windows — which is where this project is actually run —
     * `getPathname()` returns `F:\\xampp\\htdocs\\hibav2\\resources\\views\\...`, so the key came out as
     * `\\resources\\views\\...`. The *counts* still matched (the patterns below do not care about
     * separators), so the baseline looked healthy — but `copy:audit --file=resources/views/...`
     * matched nothing, and the test's "Files that grew" list would have been silently empty.
     * A key is a name that has to be typed on Windows and read on Linux; it gets normalised here.
     */
    public static function relativeKey(string $root, string $path): string
    {
        $normalise = fn (string $p) => str_replace('\\', '/', $p);

        $path = $normalise($path);
        $root = rtrim($normalise($root), '/');

        if (str_starts_with($path, $root.'/')) {
            $path = substr($path, strlen($root) + 1);
        }

        // Anything the root comparison missed: keep only the part from the first known folder.
        foreach (self::PATHS as $dir) {
            if (($at = strpos($path, $dir.'/')) !== false) {
                return substr($path, $at);
            }
        }

        return ltrim($path, '/');
    }

    /**
     * The visible English in one template.
     *
     * Everything that is not read by a human is removed first — comments, PHP, Blade echoes,
     * scripts, styles and the tags themselves — so a class name or a route never counts as copy.
     * Four attributes are kept because people do read them.
     *
     * @return list<array{line:int, text:string}>
     */
    public function scanText(string $source): array
    {
        // Keep the line numbers honest: replace what we drop with its own newlines.
        $blank = fn (string $s) => preg_replace('/[^\n]/', '', $s);

        $source = preg_replace_callback('/\{\{--.*?--\}\}/s', fn ($m) => $blank($m[0]), $source);
        $source = preg_replace_callback('/@php.*?@endphp/s', fn ($m) => $blank($m[0]), $source);
        $source = preg_replace_callback('/<(script|style)\b.*?<\/\1>/s', fn ($m) => $blank($m[0]), $source);
        // Order matters: `{!! !!}` first, because a `{{ }}` pattern left alone would swallow the
        // opening of a raw echo and leave its text behind as if it were copy.
        $source = preg_replace_callback('/\{!!.*?!!\}/s', fn ($m) => $blank($m[0]), $source);
        $source = preg_replace_callback('/\{\{.*?\}\}/s', fn ($m) => $blank($m[0]), $source);
        $source = preg_replace_callback('/<!--.*?-->/s', fn ($m) => $blank($m[0]), $source);

        // Blade directives, with or without arguments: `@if($x)`, `@foreach(...)`, `@endif`.
        // Their arguments are PHP, and PHP reads a lot like English ("foreach($wards as $ward").
        $source = preg_replace_callback(
            '/@[a-zA-Z]+\s*(\((?:[^()]++|(?1))*\))?/',
            fn ($m) => $blank($m[0]),
            $source
        );

        // JS line comments and block comments (this also covers `//` inside a blade @push block).
        $source = preg_replace_callback('~^(\s*//.*)$~m', fn ($m) => $blank($m[0]), $source);
        $source = preg_replace_callback('~/\*.*?\*/~s', fn ($m) => $blank($m[0]), $source);

        // The four attributes a member really reads, pulled out before the tags are stripped.
        $attributes = [];
        foreach (['aria-label', 'alt', 'title', 'placeholder'] as $attr) {
            if (preg_match_all('/'.$attr.'="([^"]*)"/i', $source, $m, PREG_OFFSET_CAPTURE)) {
                foreach ($m[1] as [$value, $offset]) {
                    $attributes[] = [
                        'line' => substr_count(substr($source, 0, $offset), "\n") + 1,
                        'text' => $this->clean($value),
                    ];
                }
            }
        }

        $text = preg_replace_callback('/<[^>]*>/s', fn ($m) => $blank($m[0]), $source);

        $findings = [];

        foreach (explode("\n", $text) as $i => $line) {
            foreach ($this->runs($line) as $run) {
                $findings[] = ['line' => $i + 1, 'text' => $run];
            }
        }

        foreach ($attributes as $attr) {
            foreach ($this->runs($attr['text']) as $run) {
                $findings[] = ['line' => $attr['line'], 'text' => $run];
            }
        }

        // One entry per line+text, in file order.
        usort($findings, fn ($a, $b) => [$a['line'], $a['text']] <=> [$b['line'], $b['text']]);

        return array_values(array_unique($findings, SORT_REGULAR));
    }

    /**
     * English runs of three or more words inside one line.
     *
     * Three, not one: "Give" alone is a label that a Bangla page may legitimately carry as the
     * primary line of a bilingual pair, and flagging every single word would bury the real
     * finding — a sentence — under hundreds of false ones.
     *
     * @return list<string>
     */
    protected function runs(string $line): array
    {
        $line = $this->clean($line);

        // Words that are letters, with optional apostrophes; no digits, no punctuation runs.
        preg_match_all("/[A-Za-z][A-Za-z'’-]*/", $line, $words, PREG_OFFSET_CAPTURE);

        $runs = [];
        $current = [];
        $lastEnd = -1;

        foreach ($words[0] as [$word, $offset]) {
            // A gap bigger than ", " / " · " breaks a sentence.
            $gap = $lastEnd < 0 ? 0 : $offset - $lastEnd;
            $contiguous = $gap <= 3;

            if (! $contiguous) {
                $this->flush($current, $runs);
                $current = [];
            }

            if (in_array($word, self::KEEP, true)) {
                $this->flush($current, $runs);
                $current = [];
                $lastEnd = $offset + strlen($word);

                continue;
            }

            $current[] = [$word, $offset];
            $lastEnd = $offset + strlen($word);
        }

        $this->flush($current, $runs);

        return $runs;
    }

    protected function flush(array $current, array &$runs): void
    {
        if (count($current) < 3) {
            return;
        }

        $from = $current[0][1];
        $last = end($current);
        $to = $last[1] + strlen($last[0]);

        // Strip anything that is not a letter or a space from the edges.
        $text = trim(preg_replace('/\s+/', ' ', substr($this->buffer, $from, $to - $from)), " \t.,;:·—-()[]");

        // Anything still carrying code punctuation is a leftover, not copy. Rejecting it here is
        // what keeps the report to sentences a person could actually read.
        if ($text !== '' && ! preg_match('/[$(){}\[\]_=><|\\@#%^*~`]/', $text)) {
            $runs[] = $text;
        }
    }

    /** The cleaned line currently being scanned (kept so flush() can slice it). */
    protected string $buffer = '';

    protected function clean(string $text): string
    {
        // Normalise entities and whitespace so the same sentence matches however it was typed.
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);

        $this->buffer = $text;

        return $text;
    }
}
