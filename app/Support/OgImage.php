<?php

namespace App\Support;

/**
 * Default social-sharing image (1200×630), generated with GD and cached on disk.
 * A committed copy lives at public/og-default.png so production can serve it as a
 * static file. Regenerates the storage fallback when the site name or tagline changes.
 * Text needs a TrueType font: set SITE_OG_FONT, or one of the common system fonts is used.
 */
class OgImage
{
    public const W = 1200;

    public const H = 630;

    public static function fontPath(): ?string
    {
        $candidates = array_filter([
            config('site.og_font'),
            '/System/Library/Fonts/Supplemental/Georgia Bold.ttf', '/System/Library/Fonts/Supplemental/Georgia.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf', '/usr/share/fonts/dejavu/DejaVuSerif-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSerif-Bold.ttf', '/usr/share/fonts/TTF/DejaVuSerif-Bold.ttf',
        ]);
        foreach ($candidates as $f) {
            if (is_readable($f)) {
                return $f;
            }
        }

        return null;
    }

    public static function publicPath(): string
    {
        return public_path('og-default.png');
    }

    public static function file(): string
    {
        $public = self::publicPath();
        if (is_file($public)) {
            return $public;
        }

        $hash = substr(md5(config('site.name').'|'.config('site.tagline').'|'.(self::fontPath() ?? 'nofont')), 0, 10);
        $path = storage_path("app/og/default-{$hash}.png");

        if (! is_file($path)) {
            @mkdir(dirname($path), 0775, true);
            self::render($path);
        }

        return $path;
    }

    /** Write (or overwrite) the committed default at public/og-default.png. */
    public static function generateToPublic(): string
    {
        $path = self::publicPath();
        self::render($path);

        return $path;
    }

    protected static function render(string $path): void
    {
        $im = imagecreatetruecolor(self::W, self::H);
        // Vertical sea-dark → sea gradient (#083A4E → #0B5C78), mango stripe (#F28C28).
        for ($y = 0; $y < self::H; $y++) {
            $t = $y / self::H;
            $c = imagecolorallocate($im, (int) (8 + 3 * $t), (int) (58 + 34 * $t), (int) (78 + 42 * $t));
            imageline($im, 0, $y, self::W, $y, $c);
        }
        imagefilledrectangle($im, 0, self::H - 18, self::W, self::H, imagecolorallocate($im, 242, 140, 40));

        $white = imagecolorallocate($im, 255, 255, 255);
        $ice = imagecolorallocate($im, 191, 217, 226); // --ice
        $font = self::fontPath();

        if ($font) {
            imagettftext($im, 76, 0, 80, 300, $white, $font, (string) config('site.name'));
            $y = 390;
            foreach (self::wrap((string) config('site.tagline'), 34, $font, 1040) as $line) {
                imagettftext($im, 34, 0, 80, $y, $ice, $font, $line);
                $y += 54;
            }
        }

        imagepng($im, $path, 6);
        imagedestroy($im);
    }

    /** @return list<string> */
    protected static function wrap(string $text, int $size, string $font, int $maxWidth): array
    {
        $lines = [];
        $line = '';
        foreach (explode(' ', $text) as $word) {
            $try = trim($line.' '.$word);
            $box = imagettfbbox($size, 0, $font, $try);
            if ($line !== '' && ($box[2] - $box[0]) > $maxWidth) {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $try;
            }
        }

        return array_merge($lines, $line !== '' ? [$line] : []);
    }
}
