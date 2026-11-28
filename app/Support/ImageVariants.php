<?php

namespace App\Support;

use App\Models\Media;
use GdImage;
use Illuminate\Support\Facades\Storage;

/**
 * Builds responsive WebP variants with GD (no third-party package).
 * Keeps the original upload untouched except for capping its size and fixing EXIF rotation.
 */
class ImageVariants
{
    public const WIDTHS = [400, 800, 1200, 1600];

    public const MAX_PIXELS = 40_000_000;

    public static function generate(Media $media): void
    {
        $disk = Storage::disk($media->disk);
        $abs = $disk->path($media->path);

        $info = @getimagesize($abs);
        if (! $info || $info[0] * $info[1] > self::MAX_PIXELS) {
            return;
        }

        $src = self::load($abs, $info[2]);
        if (! $src) {
            return;
        }
        $src = self::orient($src, $abs, $info[2]);
        [$w, $h] = [imagesx($src), imagesy($src)];

        $base = preg_replace('/\.[A-Za-z0-9]+$/', '', $media->path);
        // Every standard width below the original, plus the original width (capped) — never upscale.
        $targets = collect(self::WIDTHS)->filter(fn ($x) => $x < $w)->push(min($w, max(self::WIDTHS)))->unique()->sort()->values();

        $variants = [];
        foreach ($targets as $target) {
            $img = $target === $w ? $src : imagescale($src, $target, -1, IMG_BILINEAR_FIXED);
            $path = "{$base}-{$target}.webp";
            imagewebp($img, $disk->path($path), 80);
            $variants[$target] = $path;
        }

        $media->update(['width' => $w, 'height' => $h, 'variants' => $variants]);
    }

    protected static function load(string $path, int $type): GdImage|false
    {
        return match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            IMAGETYPE_AVIF => function_exists('imagecreatefromavif') ? @imagecreatefromavif($path) : false,
            default => false,
        };
    }

    protected static function orient(GdImage $img, string $path, int $type): GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $img;
        }
        $o = @exif_read_data($path)['Orientation'] ?? 1;
        $rotated = match ($o) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };

        return $rotated ?: $img;
    }
}
