<?php

namespace App\Support;

use App\Models\AdminSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Cloudflare R2 settings (v2 screen 49).
 *
 * R2 is S3-compatible, so the standard `s3` driver works — it only needs a custom
 * endpoint and region `auto`. Credentials are stored in admin_settings and
 * injected into the disk config at request time, so a steward can point the app at
 * a bucket without a deploy or .env edit.
 *
 * The secret is write-only in the UI: the screen shows whether one is stored, never
 * the value itself.
 */
class R2Config
{
    public const FIELDS = [
        'bucket' => 'R2 bucket name',
        'endpoint' => 'Endpoint (https://<account_id>.r2.cloudflarestorage.com)',
        'public_url' => 'Public bucket URL (https://media.example.com)',
        'access_key' => 'Access key ID',
        'region' => 'Region (auto)',
    ];

    /** Stored values with the secret kept out. */
    public static function values(): array
    {
        return [
            'bucket' => AdminSetting::get('storage.r2.bucket', env('R2_BUCKET')),
            'endpoint' => AdminSetting::get('storage.r2.endpoint', env('R2_ENDPOINT')),
            'public_url' => AdminSetting::get('storage.r2.public_url', env('R2_PUBLIC_URL')),
            'access_key' => AdminSetting::get('storage.r2.access_key', env('R2_ACCESS_KEY_ID')),
            'region' => AdminSetting::get('storage.r2.region', env('R2_REGION', 'auto')),
            'has_secret' => filled(AdminSetting::get('storage.r2.secret', env('R2_SECRET_ACCESS_KEY'))),
            'path_style' => (bool) AdminSetting::get('storage.r2.path_style', env('R2_PATH_STYLE', true)),
        ];
    }

    /**
     * Push the saved values into the `r2` disk so Storage::disk('r2') works.
     *
     * `disk_url` comes from Storage::disk('r2')->url() rather than from config(), so
     * the public bucket URL saved on the screen is used even when config was cached
     * (config files are read before providers, and the screen writes to the database).
     */
    public static function apply(?string $diskUrl = null): void
    {
        $v = self::values();
        $secret = AdminSetting::get('storage.r2.secret', env('R2_SECRET_ACCESS_KEY'));

        config([
            'filesystems.disks.r2.key' => $v['access_key'],
            'filesystems.disks.r2.secret' => $secret,
            'filesystems.disks.r2.region' => $v['region'] ?: 'auto',
            'filesystems.disks.r2.bucket' => $v['bucket'],
            'filesystems.disks.r2.endpoint' => $v['endpoint'],
            'filesystems.disks.r2.url' => $diskUrl ?: $v['public_url'],
            'filesystems.disks.r2.use_path_style_endpoint' => (bool) $v['path_style'],
        ]);
    }

    public static function save(array $data): void
    {
        foreach (['bucket', 'endpoint', 'public_url', 'access_key', 'region'] as $key) {
            AdminSetting::put('storage.r2.'.$key, $data[$key] ?? null);
        }

        AdminSetting::put('storage.r2.path_style', (bool) ($data['path_style'] ?? true));

        // Blank secret = keep the stored one (it is never echoed back).
        if (filled($data['secret'] ?? null)) {
            AdminSetting::put('storage.r2.secret', $data['secret']);
        }
    }

    public static function isConfigured(): bool
    {
        $v = self::values();

        return filled($v['bucket']) && filled($v['endpoint']) && $v['has_secret'] && filled($v['access_key']);
    }

    /**
     * Write, read back and delete a tiny probe object.
     *
     * This is a real round-trip — it proves the bucket, endpoint, key and secret
     * all agree. Nothing is reported as working unless all three steps succeed.
     *
     * @return array{ok: bool, message: string, latency_ms: ?int}
     */
    public static function test(): array
    {
        if (! class_exists(\League\Flysystem\AwsS3V3\AwsS3V3Adapter::class)) {
            return [
                'ok' => false,
                'message' => 'The S3 adapter is not installed. Run: composer require league/flysystem-aws-s3-v3 "^3.0"',
                'latency_ms' => null,
            ];
        }

        if (! self::isConfigured()) {
            return [
                'ok' => false,
                'message' => 'Fill in bucket, endpoint, access key and secret first.',
                'latency_ms' => null,
            ];
        }

        self::apply();

        $path = 'health/r2-'.Str::random(8).'.txt';
        $start = microtime(true);

        try {
            Storage::disk('r2')->put($path, 'hiba probe '.now()->toIso8601String(), ['visibility' => 'public']);
            $written = Storage::disk('r2')->get($path);
            Storage::disk('r2')->delete($path);
            $ms = (int) round((microtime(true) - $start) * 1000);

            if (! str_contains((string) $written, 'hiba probe')) {
                return ['ok' => false, 'message' => 'Write succeeded but the read-back did not match.', 'latency_ms' => $ms];
            }

            return ['ok' => true, 'message' => "Bucket “".config('filesystems.disks.r2.bucket')."” accepted a write, read and delete.", 'latency_ms' => $ms];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => 'Connection failed: '.$e->getMessage(), 'latency_ms' => null];
        }
    }
}
