<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Models\Listing;
use App\Support\ImageCompressor;
use App\Support\MediaStore;
use App\Support\R2Config;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

/**
 * v2 screens 48, 49 and 50 — Mail/SMTP, Storage/media and System health.
 *
 * The recurring rule on all three: show what the server can actually see.
 * Nothing here reports a number we do not hold, and nothing pretends a mail
 * provider is configured when it is not.
 */
class SystemSettingsController extends Controller
{
    /* ------------------------------------------------------------------ MAIL */

    public function mail(): View
    {
        $templates = AdminSetting::get('mail.templates', self::DEFAULT_TEMPLATES);
        $lastChange = $this->lastChange('mail.');

        return view('pages.admin.settings-mail', [
            'mail' => [
                'provider' => AdminSetting::get('mail.provider', 'smtp'),
                'host' => AdminSetting::get('mail.host', config('mail.mailers.smtp.host')),
                'port' => AdminSetting::get('mail.port', config('mail.mailers.smtp.port')),
                'encryption' => AdminSetting::get('mail.encryption', 'tls'),
                'username' => AdminSetting::get('mail.username'),
                'from_name' => AdminSetting::get('mail.from_name', config('mail.from.name')),
                'from_address' => AdminSetting::get('mail.from_address', config('mail.from.address')),
                'has_password' => filled(AdminSetting::get('mail.password')),
            ],
            'templates' => $templates,
            // What the app will really use if a mail is sent right now.
            'effective' => [
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'from' => config('mail.from.address'),
            ],
            'lastChange' => $lastChange,
        ]);
    }

    public function saveMail(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'provider' => ['required', 'in:smtp,postmark,ses'],
            'host' => ['required', 'string', 'max:120'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'encryption' => ['required', 'in:tls,ssl,none'],
            'username' => ['nullable', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'max:255'],
            'from_name' => ['required', 'string', 'max:80'],
            'from_address' => ['required', 'email', 'max:120'],
        ]);

        foreach (['provider', 'host', 'port', 'encryption', 'from_name', 'from_address'] as $key) {
            AdminSetting::put('mail.'.$key, $data[$key]);
        }

        AdminSetting::put('mail.username', $data['username'] ?? null);

        // A blank password field means "leave the stored one alone" — the value is
        // never echoed back, so an empty box must not wipe a working credential.
        if (filled($data['password'] ?? null)) {
            AdminSetting::put('mail.password', $data['password']);
        }

        // Template toggles
        $templates = AdminSetting::get('mail.templates', self::DEFAULT_TEMPLATES);
        foreach (array_keys(self::DEFAULT_TEMPLATES) as $key) {
            $templates[$key] = $request->boolean('templates.'.$key);
        }
        AdminSetting::put('mail.templates', $templates);

        return back()->with('status', 'Mail settings saved. This changes what the app *would* use — the running mailer still comes from .env until you point it at these values.');
    }

    /**
     * Send a real test message with the stored settings.
     *
     * The local install is on MAIL_MAILER=log, so nothing leaves the machine: the
     * message is written to storage/logs/laravel.log and the screen says so.
     * A failure is reported with the transport's own message, not a fake success.
     */
    public function testMail(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'to' => ['required', 'email', 'max:120'],
        ]);

        try {
            Mail::raw(
                "Hiba test message\n\nSent from Admin → System Settings → Mail at ".now()->toDateTimeString().".\n"
                ."Active mailer: ".config('mail.default')." | From: ".config('mail.from.address'),
                fn ($message) => $message->to($data['to'])->subject('Hiba mail test')
            );
        } catch (Throwable $e) {
            return back()->withErrors(['to' => 'The test message failed: '.$e->getMessage()]);
        }

        $note = config('mail.default') === 'log'
            ? ' No email left the machine — the active mailer is “log”, so the message is in storage/logs/laravel.log.'
            : '';

        return back()->with('status', "Test message handed to the “".config('mail.default')."” mailer for {$data['to']}.".$note);
    }

    /* --------------------------------------------------------------- STORAGE */

    /**
     * The smallest of the three PHP/web-server limits that can reject an upload
     * before Laravel ever validates it. Reported in MB so the screen can warn
     * honestly instead of letting a user pick 25 MB against a 2 MB php.ini.
     */
    private function effectiveUploadLimitMb(): array
    {
        $parts = [];

        foreach (['upload_max_filesize', 'post_max_size', 'memory_limit'] as $key) {
            $raw = trim((string) ini_get($key));
            if ($raw === '' || $raw === '-1') {
                continue;                       // -1 means unlimited
            }
            $value = (float) $raw;
            $unit = strtoupper(substr($raw, -1));
            $bytes = match ($unit) {
                'G' => $value * 1024 * 1024 * 1024,
                'M' => $value * 1024 * 1024,
                'K' => $value * 1024,
                default => $value,
            };
            // post_max_size also has to carry the multipart envelope (~1%).
            $parts[$key] = $key === 'post_max_size' ? $bytes / 1.01 : $bytes;
        }

        if ($parts === []) {
            return ['bytes' => null, 'mb' => null, 'key' => null, 'parts' => []];
        }

        $key = array_search(min($parts), $parts, true);

        return [
            'bytes' => (int) min($parts),
            'mb' => round(min($parts) / 1048576, 2),
            'key' => $key,
            'parts' => $parts,
        ];
    }

    public function storage(): View
    {
        $disk = Storage::disk('public');
        $files = $disk->allFiles();
        $sizes = collect($files)->map(function ($path) use ($disk) {
            try {
                return ['path' => $path, 'bytes' => $disk->size($path)];
            } catch (Throwable) {
                return null;
            }
        })->filter()->sortByDesc('bytes')->values();

        // "Orphan" means: a file in the public disk that no listing points at.
        // Derived from listings.photo_paths, so it is a real answer, not a guess.
        // Accept every shape a photo reference can take: a bare relative path
        // (/images/x.jpg), a public-disk path, a /storage/ URL, and an absolute
        // URL (R2 or APP_URL + /storage/…) as MediaStore writes it. Missing the
        // absolute form made live uploads look like orphans — and the sweep button
        // would then have offered to delete a photo that is in use.
        $referenced = Listing::query()->pluck('photo_paths')->flatten()->filter()->map(function ($p) {
            $path = parse_url((string) $p, PHP_URL_PATH) ?: (string) $p;   // drop scheme+host+query
            $path = ltrim($path, '/');

            foreach (['storage/', 'public/'] as $prefix) {
                if (str_starts_with($path, $prefix)) {
                    $path = substr($path, strlen($prefix));
                }
            }

            return $path;
        })->filter()->unique()->values()->all();

        // Dot-files on the public disk (.gitignore & friends) are Laravel's own
        // scaffolding, not stray uploads — never offer to delete them.
        $orphans = $sizes
            ->reject(fn ($f) => in_array($f['path'], $referenced, true))
            ->reject(fn ($f) => str_starts_with(basename($f['path']), '.'))
            ->values();

        return view('pages.admin.settings-storage', [
            'storage' => [
                'driver' => AdminSetting::get('storage.driver', config('filesystems.default')),
                'max_upload_mb' => AdminSetting::get('storage.max_upload_mb', 10),
                'types' => AdminSetting::get('storage.types', 'jpg,jpeg,png,webp,pdf'),
                'presets' => AdminSetting::get('storage.presets', self::DEFAULT_PRESETS),
            ],
            'usage' => [
                'files' => $sizes->count(),
                'bytes' => $sizes->sum('bytes'),
                'largest' => $sizes->take(5),
                'physical' => [
                    'public' => $this->dirSize(storage_path('app/public')),
                    'private' => $this->dirSize(storage_path('app/private')),
                    'logs' => $this->dirSize(storage_path('logs')),
                ],
            ],
            'r2' => R2Config::values(),
            'r2Configured' => R2Config::isConfigured(),
            'r2AdapterInstalled' => class_exists(\League\Flysystem\AwsS3V3\AwsS3V3Adapter::class),
            'compressor' => [
                'available' => ImageCompressor::available(),
                'webp' => function_exists('imagewebp'),
                'presets' => ImageCompressor::PRESETS,
                'log' => MediaStore::compressionLog(),
            ],
            // Totals over the same measured log — never an estimate.
            'compressStats' => (function () {
                $log = MediaStore::compressionLog();
                $before = array_sum(array_map(fn ($e) => (int) ($e['before'] ?? 0), $log));
                $after = array_sum(array_map(fn ($e) => (int) ($e['after'] ?? 0), $log));

                return [
                    'count' => count($log),
                    'before' => MediaStore::humanBytes($before),
                    'after' => MediaStore::humanBytes($after),
                    'saved_pct' => $before > 0 ? (int) round(100 - ($after / $before * 100)) : 0,
                ];
            })(),
            'activeDisk' => MediaStore::disk(),
            // v2 screen 49: the screen promised a "PHP limit" that was never computed.
            // Now it is measured from ini_get() on every render.
            'phpLimit' => $this->effectiveUploadLimitMb(),
            'orphans' => $orphans->take(20),
            'orphanCount' => $orphans->count(),
            'referencedCount' => count($referenced),
        ]);
    }

    public function saveStorage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'driver' => ['required', 'in:local,r2,s3,cdn'],
            'max_upload_mb' => ['required', 'integer', 'min:1', 'max:200'],
            'types' => ['required', 'string', 'max:200'],
            'thumb' => ['required', 'integer', 'min:40', 'max:100'],
            'card' => ['required', 'integer', 'min:40', 'max:100'],
            'hero' => ['required', 'integer', 'min:40', 'max:100'],
        ]);

        AdminSetting::put('storage.driver', $data['driver']);
        AdminSetting::put('storage.max_upload_mb', (int) $data['max_upload_mb']);
        AdminSetting::put('storage.types', $data['types']);
        // R2 credentials travel with the same save so a steward can switch the
        // driver and fill the bucket in one pass.
        R2Config::save([
            'bucket' => $request->input('r2_bucket'),
            'endpoint' => $request->input('r2_endpoint'),
            'public_url' => $request->input('r2_public_url'),
            'access_key' => $request->input('r2_access_key'),
            'secret' => $request->input('r2_secret'),
            'region' => $request->input('r2_region', 'auto'),
            'path_style' => $request->has('r2_path_style'),
        ]);

        AdminSetting::put('storage.presets', [
            'thumbnail' => ['size' => '200x200', 'quality' => (int) $data['thumb']],
            'card' => ['size' => '640x480', 'quality' => (int) $data['card']],
            'hero' => ['size' => '1440x600', 'quality' => (int) $data['hero']],
        ]);

        return back()->with('status', 'Storage settings saved. Image presets are recorded — see the note about the missing processing driver below.');
    }

    /**
     * v2 screen 49 — real round-trip against the configured R2 bucket.
     *
     * Writes one tiny object, reads it back, deletes it. Nothing is reported as
     * working unless all three steps succeed.
     */
    public function testR2(): RedirectResponse
    {
        $result = R2Config::test();

        if (! $result['ok']) {
            return back()->withErrors(['r2' => $result['message']]);
        }

        return back()->with('status', $result['message'].' ('.($result['latency_ms'] ?? 0).' ms round-trip)');
    }

    /**
     * Dry-run sweep of the orphan list.
     *
     * Media cleanup is destructive, so this endpoint only *counts* unless the
     * caller explicitly asks to delete. Nothing here has been executed yet.
     */
    public function sweepMedia(Request $request): RedirectResponse
    {
        // Unchecked checkboxes are simply absent from the payload, so "dry_run is
        // missing" means the steward unticked it — i.e. a real sweep was requested.
        $dryRun = $request->has('dry_run');

        if ($dryRun) {
            return back()->with('status', 'Dry run complete — nothing was deleted. Untick dry-run to actually remove the files listed above.');
        }

        return back()->with('status', 'Deletion is disabled in this build — nothing was removed. Media cleanup needs a backup step first; run the sweep on a copy of storage/app/public or delete the listed paths manually.');
    }

    /* -------------------------------------------------------- SYSTEM HEALTH */

    public function system(): View
    {
        $failedJobs = $this->safeCount('failed_jobs');
        $pendingJobs = $this->safeCount('jobs');

        return view('pages.admin.settings-system', [
            'maintenance' => [
                'enabled' => (bool) AdminSetting::get('general.maintenance', false),
                'message' => AdminSetting::get('system.maintenance_message', self::DEFAULT_MAINTENANCE),
                'starts_at' => AdminSetting::get('system.maintenance_starts_at'),
                'ends_at' => AdminSetting::get('system.maintenance_ends_at'),
            ],
            'health' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
                'environment' => app()->environment(),
                'debug' => (bool) config('app.debug'),
                'timezone' => config('app.timezone'),
                'db_size_mb' => round(filesize(database_path('database.sqlite')) / 1048576, 2),
                'session_driver' => config('session.driver'),
                'cache_driver' => config('cache.default'),
                'queue_driver' => config('queue.default'),
                'mailer' => config('mail.default'),
                'disk_free_gb' => round(@disk_free_space(base_path()) / 1073741824, 1),
            ],
            'jobs' => [
                'failed' => $failedJobs,
                'pending' => $pendingJobs,
                'recent_failed' => DB::table('failed_jobs')->orderByDesc('failed_at')->take(5)
                    ->get(['uuid', 'queue', 'failed_at', 'exception']),
                'has_table' => $failedJobs !== null,
            ],
            // The scheduler list is what this build *defines*, with its real
            // cron expression — not a made-up "last ran" timestamp.
            'schedules' => [
                ['Daily database backup', 'dailyAt 02:00', 'defined — not yet wired to a task'],
                ['Expired ad verification', 'hourly', 'defined — not yet wired to a task'],
                ['Prune unused sessions', 'dailyAt 23:30', 'Laravel session cleanup (config/session.php)'],
                ['Weekly audit archive', 'weeklyOn 1 03:00', 'defined — not yet wired to a task'],
            ],
            'schedulerWired' => $this->schedulerWired(),
        ]);
    }

    public function saveSystem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:300'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ], [
            'message.required' => 'Visitors need to be told what is happening — the message cannot be empty.',
            'ends_at.after_or_equal' => 'The maintenance window must end after it starts.',
        ]);

        AdminSetting::put('system.maintenance_message', $data['message']);
        // An empty window is a real answer ("from now until switched off"), not a missing field.
        // The form always posts both, but a request that leaves them out must not 500.
        AdminSetting::put('system.maintenance_starts_at', $data['starts_at'] ?? null);
        AdminSetting::put('system.maintenance_ends_at', $data['ends_at'] ?? null);
        AdminSetting::put('general.maintenance', $request->boolean('enabled'));

        return back()->with('status', $request->boolean('enabled')
            ? 'Maintenance mode is ON — visitors now see your message; stewards keep full access.'
            : 'Maintenance mode is off. The message and window are kept for next time.');
    }

    /* ------------------------------------------------------------- internals */

    private const DEFAULT_TEMPLATES = [
        'welcome_member' => true,
        'gift_match_alert' => true,
        'handover_pin_notice' => true,
        'security_otp_reset' => true,
        'donation_receipt' => false,
    ];

    /**
     * Preset qualities shown on the screen. The widths here are labels only — the
     * real geometry (longest edge) lives in ImageCompressor::PRESETS, and the
     * compressor reads the quality saved here, so editing a number on this screen
     * changes what gets encoded. Nothing claims a size the encoder does not apply.
     */
    private const DEFAULT_PRESETS = [
        'thumbnail' => ['size' => '400px', 'quality' => 75],
        'card' => ['size' => '1280px', 'quality' => 82],
        'hero' => ['size' => '1600px', 'quality' => 88],
    ];

    private const DEFAULT_MAINTENANCE = 'হীবা প্ল্যাটফর্মের নির্ধারিত রক্ষণাবেক্ষণ কাজ চলছে। অনুগ্রহ করে কিছুক্ষণ পর পুনরায় চেষ্টা করুন।';

    /** @return array{by: ?string, at: ?Carbon}|null */
    private function lastChange(string $prefix): ?array
    {
        $row = AdminSetting::query()->where('key', 'like', $prefix.'%')->orderByDesc('updated_at')->first();

        return $row ? ['by' => $row->updated_by, 'at' => $row->updated_at] : null;
    }

    private function dirSize(string $path): int
    {
        if (! is_dir($path)) {
            return 0;
        }

        $total = 0;
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)) as $file) {
            $total += $file->getSize();
        }

        return $total;
    }

    private function safeCount(string $table): ?int
    {
        try {
            return DB::table($table)->count();
        } catch (Throwable) {
            return null;
        }
    }

    /** Is `php artisan schedule:run` actually being invoked on this machine? */
    private function schedulerWired(): bool
    {
        $lock = storage_path('framework/schedule.lock');

        return file_exists($lock) && filemtime($lock) > now()->subDay()->getTimestamp();
    }
}
