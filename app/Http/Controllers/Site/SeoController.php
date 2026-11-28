<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Article;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\NewsletterIssue;
use App\Models\Page;
use App\Models\Person;
use App\Models\RankingList;
use App\Models\Tag;
use App\Models\Venue;

class SeoController extends Controller
{
    /** @var array<string, class-string> */
    protected const TYPES = [
        'articles' => Article::class, 'events' => Event::class, 'venues' => Venue::class, 'areas' => Area::class,
        'interviews' => Interview::class, 'lists' => RankingList::class, 'developments' => Development::class,
        'pages' => Page::class, 'newsletter' => NewsletterIssue::class, 'authors' => Person::class, 'tags' => Tag::class,
    ];

    public function index()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach (array_keys(self::TYPES) as $t) {
            $xml .= '<sitemap><loc>'.e(route('sitemap.type', $t)).'</loc></sitemap>';
        }

        return response($xml.'</sitemapindex>', 200, ['Content-Type' => 'application/xml']);
    }

    public function type(string $type)
    {
        $class = self::TYPES[$type] ?? abort(404);
        $query = match ($type) {
            'authors' => $class::query()->where('is_author', true),
            'tags' => $class::query(),
            default => $class::published(),
        };

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($query->limit(5000)->get() as $m) {
            $mod = ($m->last_checked_at ?? $m->updated_at)?->toAtomString();
            $xml .= '<url><loc>'.e($m->url()).'</loc>'.($mod ? '<lastmod>'.$mod.'</lastmod>' : '').'</url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /login', 'Disallow: /settings', 'Disallow: /newsletter/confirm', 'Disallow: /newsletter/unsubscribe', 'Disallow: /search', '', 'Sitemap: '.route('sitemap.index')];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
