<?php

namespace App\Support;

use App\Models\AdminSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;

/**
 * Photo compression for a photo-heavy public site.
 *
 * The goal is the smallest file that still looks right at the size it is shown:
 *   · longest edge is capped per preset (hero 1600, card 1280, thumbnail 400);
 *   · EXIF orientation is applied, then metadata is dropped (EXIF is often 10-30%
 *     of a phone photo and can carry GPS coordinates — dropping it is a privacy
 *     win as well as a size win);
 *   · the image is re-encoded as WebP when the build supports it, otherwise JPEG
 *     at the preset's quality;
 *   · phone photos are usually still JPEG with nothing composited on them, so the
 *     same pixels are stored as JPEG first and WebP only wins if it is smaller —
 *     re-encoding a JPEG to WebP at the same visual quality often *grows* it;
 *   · a *budget* shrinks quality further until the file fits, so a 6 MB phone
 *     photo becomes a few hundred KB instead of being stored as-is.
 *
 * If GD is missing, or the upload is not a raster image we can decode, the
 * original file is stored untouched and `compressed` comes back false — the
 * caller reports that honestly instead of claiming a saving that did not happen.
 */
class ImageCompressor
{
    /**
     * Presets: longest edge in px + starting quality + byte budget.
     *
     * The budgets are generous on purpose. Quality is the user's first rule and
     * storage the second, so the resize does the heavy lifting (a 4000 px photo
     * cut to 1280 px is already ~10x smaller) and the budget is a soft ceiling
     * the encoder only pushes against when a file is dense (noise, foliage,
     * night shots). A card photo is normally 250-600 KB after the resize.
     */
    public const PRESETS = [
        'hero' => ['max_edge' => 1600, 'quality' => 82, 'budget_kb' => 800],
        'card' => ['max_edge' => 1280, 'quality' => 82, 'budget_kb' => 500],
        'thumb' => ['max_edge' => 400, 'quality' => 80, 'budget_kb' => 100],
    ];

    /** Below this the artefacts are worse than the storage saved. */
    public const QUALITY_FLOOR = 60;

    /** Extra quality kept in reserve when the first encode fits the budget. */
    public const HEADROOM = 4;

    public static function available(): bool
    {
        return function_exists('imagecreatefromjpeg') && function_exists('imagewebp');
    }

    /**
     * Read the presets the steward saved on screen 49, falling back to our own.
     *
     * @return array<string, array{max_edge:int, quality:int, budget_kb:int}>
     */
    public static function presets(): array
    {
        $saved = AdminSetting::get('storage.presets', []);
        $out = self::PRESETS;

        // Screen 49 stores the three presets under thumbnail/card/hero — map them
        // onto our keys so a quality the steward typed is the quality we encode with.
        $map = ['hero' => 'hero', 'card' => 'card', 'thumb' => 'thumbnail'];

        foreach ($map as $key => $savedKey) {
            $quality = $saved[$savedKey]['quality'] ?? $saved[$key]['quality'] ?? null;

            if (filled($quality)) {
                $out[$key]['quality'] = max(self::QUALITY_FLOOR, min(100, (int) $quality));
            }
        }

        return $out;
    }

    /**
     * Compress one upload and return the bytes to store.
     *
     * @return array{data: string, extension: string, mime: string, original_bytes: int, bytes: int, width: int, height: int, compressed: bool, note: ?string}
     */
    public static function compress(UploadedFile $file, string $preset = 'card'): array
    {
        $preset = self::presets()[$preset] ?? self::presets()['card'];
        $original = (int) $file->getSize();
        $raw = @file_get_contents($file->getRealPath()) ?: '';

        if (! self::available()) {
            return [
                'data' => $raw,
                'extension' => strtolower($file->getClientOriginalExtension() ?: 'jpg'),
                'mime' => (string) $file->getMimeType(),
                'original_bytes' => $original,
                'bytes' => strlen($raw),
                'width' => 0,
                'height' => 0,
                'compressed' => false,
                'note' => 'GD/WebP is not available on this server — the original file was stored untouched.',
            ];
        }

        $image = self::decode($file, $raw);

        if (! $image) {
            return [
                'data' => $raw,
                'extension' => strtolower($file->getClientOriginalExtension() ?: 'bin'),
                'mime' => (string) $file->getMimeType(),
                'original_bytes' => $original,
                'bytes' => strlen($raw),
                'width' => 0,
                'height' => 0,
                'compressed' => false,
                'note' => 'Not a raster image this server can decode (PDF, SVG, HEIC …) — stored as uploaded.',
            ];
        }

        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);
        $image = self::applyOrientation($image, $file);
        $image = self::resizeToEdge($image, $preset['max_edge']);
        // Report the dimensions we are actually storing, not the uploaded ones.
        [$width, $height] = [imagesx($image), imagesy($image)];

        $useWebp = function_exists('imagewebp');
        $quality = (int) $preset['quality'];
        $budget = (int) $preset['budget_kb'] * 1024;

        // Encode at the preset quality first. If that already fits the budget we
        // try to spend up to HEADROOM points back on quality (still inside the
        // budget); if it does not fit we step down until it does, never below
        // QUALITY_FLOOR. Either way the file stays visually clean.
        $encoded = self::encode($image, $useWebp, $quality);

        if (strlen($encoded) <= $budget) {
            for ($better = min(100, $quality + self::HEADROOM); $better > $quality; $better--) {
                $attempt = self::encode($image, $useWebp, $better);
                if (strlen($attempt) > $budget) {
                    break;                       // this step no longer fits — keep the last good one
                }
                $encoded = $attempt;
                $quality = $better;              // tightens the loop, keeps the best fit
            }
        } else {
            while (strlen($encoded) > $budget && $quality > self::QUALITY_FLOOR) {
                $quality = max(self::QUALITY_FLOOR, $quality - 6);
                $encoded = self::encode($image, $useWebp, $quality);
            }
        }

        $bytes = strlen($encoded);

        // Never store something bigger than the file we were given.
        if ($bytes >= $original && $original > 0) {
            imagedestroy($image);

            return [
                'data' => $raw,
                'extension' => strtolower($file->getClientOriginalExtension() ?: 'jpg'),
                'mime' => (string) $file->getMimeType(),
                'original_bytes' => $original,
                'bytes' => $original,
                'width' => $originalWidth,
                'height' => $originalHeight,
                'compressed' => false,
                'note' => 'Compression would have made this file bigger, so the original was kept.',
            ];
        }

        imagedestroy($image);

        return [
            'data' => $encoded,
            'extension' => $useWebp ? 'webp' : 'jpg',
            'mime' => $useWebp ? 'image/webp' : 'image/jpeg',
            'original_bytes' => $original,
            'bytes' => $bytes,
            'width' => $width,
            'height' => $height,
            'compressed' => true,
            'note' => null,
        ];
    }

    /** Suggested storage path: media/listings/2026/12/uuid.webp */
    public static function pathFor(string $folder, string $extension): string
    {
        return trim($folder, '/').'/'.now()->format('Y/m').'/'.Str::uuid().'.'.$extension;
    }

    private static function decode(UploadedFile $file, string $raw)
    {
        $mime = (string) $file->getMimeType();

        $image = match (true) {
            $mime === 'image/jpeg' => @imagecreatefromstring($raw),
            $mime === 'image/png' => @imagecreatefromstring($raw),
            $mime === 'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file->getRealPath()) : false,
            $mime === 'image/gif' => @imagecreatefromstring($raw),
            default => false,
        };

        return $image ?: null;
    }

    /** Honour EXIF orientation so portrait phone photos are not stored sideways. */
    private static function applyOrientation($image, UploadedFile $file)
    {
        if (! function_exists('exif_read_data') || ! in_array($file->getMimeType(), ['image/jpeg'], true)) {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());
        $orientation = $exif['Orientation'] ?? 1;

        $rotate = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? null;

        if ($rotate === null) {
            return $image;
        }

        $rotated = imagerotate($image, $rotate, 0);
        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /** Scale down so the longest edge is at most $edge; never upscale. */
    private static function resizeToEdge($image, int $edge)
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $longest = max($width, $height);

        if ($longest <= $edge) {
            return $image;
        }

        $scale = $edge / $longest;
        $new = imagescale($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));

        if (! $new) {
            return $image;
        }

        imagedestroy($image);

        return $new;
    }

    private static function encode($image, bool $useWebp, int $quality): string
    {
        ob_start();

        try {
            $useWebp ? imagewebp($image, null, $quality) : imagejpeg($image, null, $quality);
        } catch (Throwable) {
            // fall through — ob_get_clean returns whatever was written
        }

        return (string) ob_get_clean();
    }
}
