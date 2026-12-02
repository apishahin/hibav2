<?php

namespace App\Support;

use App\Models\AdminSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Where a listing photo goes, and what it looks like when it gets there.
 *
 * The disk is chosen from the storage screen so it can be switched between the
 * local public disk (development) and Cloudflare R2 (production) without touching
 * code. Compression always runs first, so a 9 MB phone photo never reaches the
 * bucket as 9 MB.
 */
class MediaStore
{
    /** The disk that holds public photos right now. */
    public static function disk(): string
    {
        $driver = (string) AdminSetting::get('storage.driver', 'local');

        if (in_array($driver, ['r2', 's3', 'cdn'], true)) {
            // Point the r2 disk at whatever the steward saved on screen 49.
            R2Config::apply();

            return 'r2';
        }

        return 'public';
    }

    /**
     * Store one upload and return the public URL plus what happened to it.
     *
     * @return array{url: string, path: string, original_bytes: int, bytes: int, saved_pct: int, compressed: bool, note: ?string, width: int, height: int, name: string}
     */
    public static function storeListingPhoto(UploadedFile $file, string $preset = 'card'): array
    {
        $result = ImageCompressor::compress($file, $preset);
        $path = ImageCompressor::pathFor('listings', $result['extension']);
        $disk = self::disk();

        Storage::disk($disk)->put($path, $result['data'], ['visibility' => 'public']);

        $saved = $result['original_bytes'] > 0
            ? (int) round(100 - ($result['bytes'] / $result['original_bytes'] * 100))
            : 0;

        self::logCompression([
            'at' => now()->toDateTimeString(),
            'disk' => $disk,
            'name' => $file->getClientOriginalName(),
            'before' => $result['original_bytes'],
            'after' => $result['bytes'],
            'saved_pct' => max(0, $saved),
            'compressed' => $result['compressed'],
            // Stored dimensions, so screen 49 can show what was actually saved.
            'w' => $result['width'] ?? 0,
            'h' => $result['height'] ?? 0,
        ]);

        return [
            'url' => self::url($disk, $path),
            'path' => $path,
            'original_bytes' => $result['original_bytes'],
            'bytes' => $result['bytes'],
            'saved_pct' => max(0, $saved),
            'compressed' => $result['compressed'],
            'note' => $result['note'],
            'width' => $result['width'] ?? 0,
            'height' => $result['height'] ?? 0,
            'name' => $file->getClientOriginalName(),
        ];
    }

    /**
     * Keep the last 20 uploads so screen 49 can show what compression actually
     * saved — measured, not promised.
     */
    public static function logCompression(array $entry): void
    {
        $log = AdminSetting::get('storage.compression_log', []);
        array_unshift($log, $entry);
        AdminSetting::put('storage.compression_log', array_slice($log, 0, 20));
    }

    /** @return array<int, array<string, mixed>> */
    public static function compressionLog(): array
    {
        return (array) AdminSetting::get('storage.compression_log', []);
    }

    /**
     * Human summary of what a set of uploads actually cost, measured from the
     * files themselves — used in the flash message so the member is told the
     * truth ("9.4 MB → 1.1 MB (88% smaller)") instead of a vague promise.
     *
     * @param  array<int, array{original_bytes:int, bytes:int, compressed:bool}>  $results
     */
    public static function summary(array $results): string
    {
        if ($results === []) {
            return '';
        }

        $before = array_sum(array_column($results, 'original_bytes'));
        $after = array_sum(array_column($results, 'bytes'));
        $count = count($results);
        $label = $count.' photo'.($count === 1 ? '' : 's');

        if ($after >= $before) {
            return $label.' stored as uploaded (already optimised, no size change).';
        }

        $pct = (int) round(100 - ($after / max(1, $before) * 100));

        return $label.' — '.self::humanBytes($before).' → '.self::humanBytes($after).' ('.$pct.'% smaller).';
    }

    public static function humanBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1).' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    }

    /**
     * Public URL for a stored path on a given disk.
     *
     * The local public disk is served through the `public/storage` symlink, so the
     * URL is a plain `/storage/...` path: it works on the deployed host regardless
     * of APP_URL, and it degrades honestly if `php artisan storage:link` has not
     * been run yet (404 on one image) instead of hard-coding localhost into the
     * database. Only remote disks (R2) get an absolute URL, because there is no
     * local path to serve them from.
     */
    public static function url(string $disk, string $path): string
    {
        if ($disk === 'public') {
            return '/storage/'.ltrim($path, '/');
        }

        // Remote disks (R2, S3): apply the saved bucket + public URL first, then let
        // the adapter build the URL — it also honours the R2 custom domain.
        try {
            R2Config::apply(self::publicUrl());

            return Storage::disk($disk)->url($path);
        } catch (Throwable) {
            return rtrim((string) (self::publicUrl() ?: config('app.url')), '/').'/'.ltrim($path, '/');
        }
    }

    /** The custom-domain / public URL saved for the R2 bucket, if any. */
    public static function publicUrl(): ?string
    {
        $url = AdminSetting::get('storage.r2.public_url');

        return filled($url) ? rtrim((string) $url, '/') : null;
    }

    /**
     * Friendly messages for the upload rules, so a member who picks a 30 MB photo
     * is told the limit in MB — not "the photos.0 field must not be greater than
     * 25600 kilobytes".
     *
     * @return array<string, string>
     */
    public static function uploadMessages(): array
    {
        $maxMb = (int) AdminSetting::get('storage.max_upload_mb', 10);
        $types = (string) AdminSetting::get('storage.types', 'jpg,jpeg,png,webp,pdf');

        return [
            'photos.max' => 'Please choose at most 6 photos at a time.',
            'photos.*.max' => 'Each photo must be '.$maxMb.' MB or smaller (the limit set in Storage & media). '
                .'Photos are compressed after upload — a phone photo usually ends up a few hundred KB.',
            'photos.*.mimes' => 'Only these file types are accepted: '.str_replace(',', ', ', $types).'.',
            'photos.*.uploaded' => 'The photo could not be uploaded. The server rejected the file size — '
                .'raise upload_max_filesize / post_max_size in php.ini, or pick a smaller photo.',
        ];
    }

    /** Field labels used inside those messages. */
    public static function uploadAttributes(): array
    {
        return ['photos' => 'photos', 'photos.*' => 'photo'];
    }

    /**
     * Validation rules for an upload, from the saved policy (max size + types).
     *
     * @return array<int, string>
     */
    public static function uploadRules(bool $required = false): array
    {
        $maxMb = (int) AdminSetting::get('storage.max_upload_mb', 10);
        $types = (string) AdminSetting::get('storage.types', 'jpg,jpeg,png,webp,pdf');

        // jpg implies jpeg for the validator; keep the list exactly as configured.
        $mimes = implode(',', array_filter(array_map('trim', explode(',', $types))));

        return [
            $required ? 'required' : 'nullable',
            'file',
            'max:'.($maxMb * 1024),          // Laravel's max for files is in KB
            'mimes:'.$mimes,
        ];
    }
}
