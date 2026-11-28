<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Markdown
{
    /** Render staff-written Markdown safely (raw HTML stripped, unsafe links blocked). */
    public static function render(?string $text, bool $hasAffiliate = false): HtmlString
    {
        $html = Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        // External links: nofollow + noopener; affiliate/sponsored content gets rel="sponsored".
        $rel = $hasAffiliate ? 'sponsored nofollow noopener' : 'noopener';
        $html = preg_replace('/<a href="(https?:\/\/[^"]+)"/i', '<a rel="'.$rel.'" href="$1"', $html);

        $html = self::inlineImages($html);

        return new HtmlString($html);
    }

    /** `![alt](media:12)` → a responsive <figure> using the media library (credit shown as caption). */
    protected static function inlineImages(string $html): string
    {
        return preg_replace_callback('/<img src="media:(\d+)"(?: alt="([^"]*)")?[^>]*>/', function ($m) {
            $media = Media::find((int) $m[1]);
            if (! $media) {
                return '';
            }
            $img = Blade::render(
                '<x-site.img :media="$m" sizes="(min-width: 768px) 768px, 100vw" class="w-full rounded-lg" />',
                ['m' => $media],
            );

            return '<figure class="my-6">'.$img.($media->credit ? '<figcaption class="mt-1 text-xs text-slate-500">'.e($media->credit).'</figcaption>' : '').'</figure>';
        }, $html);
    }
}
