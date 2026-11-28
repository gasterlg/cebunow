<?php

namespace App\Support;

use App\Enums\VenueCategory;
use App\Models\Area;
use App\Models\Article;
use App\Models\Checklist;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Media;
use App\Models\Person;
use App\Models\RankingList;
use App\Models\Venue;
use Illuminate\Support\HtmlString;

/** schema.org structured data per spec §16.8. */
class JsonLd
{
    public static function script(array ...$graphs): HtmlString
    {
        $out = '';
        foreach ($graphs as $g) {
            $json = json_encode(['@context' => 'https://schema.org'] + $g, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
            $out .= '<script type="application/ld+json">'.$json.'</script>'."\n";
        }

        return new HtmlString($out);
    }

    public static function site(): array
    {
        return [
            '@graph' => [
                ['@type' => 'Organization', '@id' => url('/').'#org', 'name' => config('site.name'), 'url' => url('/'),
                    'description' => config('site.tagline'), 'sameAs' => array_values(array_filter([config('site.linkedin_url')]))],
                ['@type' => 'WebSite', 'name' => config('site.name'), 'url' => url('/'),
                    'publisher' => ['@id' => url('/').'#org'],
                    'potentialAction' => ['@type' => 'SearchAction', 'target' => url('/search').'?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
            ],
        ];
    }

    /** @param list<array{0:string,1:?string}> $crumbs [label, url] */
    public static function breadcrumbs(array $crumbs): array
    {
        return ['@type' => 'BreadcrumbList', 'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => array_filter([
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] ?? null,
        ]))->all()];
    }

    protected static function image(?Media $m): ?string
    {
        return $m ? url($m->url()) : null;
    }

    protected static function person(?Person $p): ?array
    {
        return $p ? array_filter(['@type' => 'Person', 'name' => $p->name, 'url' => $p->is_author ? $p->url() : null]) : null;
    }

    public static function article(Article $a): array
    {
        $base = array_filter([
            '@type' => 'Article', 'headline' => $a->title, 'description' => $a->seo_description ?: $a->excerpt(),
            'image' => self::image($a->hero), 'author' => self::person($a->author),
            'datePublished' => $a->published_at?->toIso8601String(), 'dateModified' => ($a->last_checked_at ?? $a->updated_at)?->toIso8601String(),
            'publisher' => ['@id' => url('/').'#org'], 'mainEntityOfPage' => $a->url(),
        ]);

        if ($a->kind->value === 'review' && $a->venue) {
            $base['@type'] = 'Review';
            $base['itemReviewed'] = self::venue($a->venue, false);
            unset($base['headline']);
            $base['name'] = $a->title;
        }

        return $base;
    }

    public static function event(Event $e): array
    {
        $place = $e->venue
            ? array_filter(['@type' => 'Place', 'name' => $e->venue->name, 'address' => $e->venue->address,
                'geo' => $e->venue->lat ? ['@type' => 'GeoCoordinates', 'latitude' => $e->venue->lat, 'longitude' => $e->venue->lng] : null])
            : array_filter(['@type' => 'Place', 'name' => $e->venue_text ?: 'Cebu', 'address' => $e->venue_text ?: 'Cebu, Philippines']);

        return array_filter([
            '@type' => 'Event', 'name' => $e->title, 'description' => $e->why_go ?: $e->description,
            'startDate' => Manila::at($e->start_at)?->toIso8601String(), 'endDate' => Manila::at($e->end_at)?->toIso8601String(),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => $place, 'image' => self::image($e->hero),
            'organizer' => $e->organizer ? ['@type' => 'Organization', 'name' => $e->organizer->name] : null,
            'offers' => ($e->is_free || $e->price_min_php) ? array_filter([
                '@type' => 'Offer', 'price' => $e->is_free ? 0 : $e->price_min_php, 'priceCurrency' => 'PHP',
                'url' => $e->ticket_url ?: $e->url(), 'availability' => 'https://schema.org/InStock',
            ], fn ($v) => $v !== null) : null,
        ], fn ($v) => $v !== null && $v !== '');
    }

    public static function venue(Venue $v, bool $context = true): array
    {
        $type = match ($v->category) {
            VenueCategory::Restaurant => 'Restaurant', VenueCategory::Cafe => 'CafeOrCoffeeShop', VenueCategory::Bar => 'BarOrPub',
            VenueCategory::Dentist => 'Dentist', VenueCategory::Clinic, VenueCategory::Doctor => 'MedicalClinic',
            VenueCategory::Lawyer => 'LegalService', VenueCategory::Accountant => 'AccountingService',
            VenueCategory::TourOperator => 'TouristInformationCenter', default => 'Store',
        };

        return array_filter([
            '@type' => $type, 'name' => $v->name, 'description' => $v->summary,
            'address' => $v->address ? ['@type' => 'PostalAddress', 'streetAddress' => $v->address, 'addressCountry' => 'PH'] : null,
            'geo' => $v->lat ? ['@type' => 'GeoCoordinates', 'latitude' => $v->lat, 'longitude' => $v->lng] : null,
            'telephone' => $v->phone, 'url' => $v->website ?: $v->url(),
            'priceRange' => $v->price_level ? str_repeat('₱', $v->price_level) : null,
            'image' => self::image($v->hero),
            'sameAs' => collect($v->social_links ?? [])->pluck('url')->filter()->values()->all() ?: null,
            'openingHoursSpecification' => collect($v->opening_hours ?? [])->map(fn ($h) => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['days'] ?? '', 'description' => $h['hours'] ?? ''])->all() ?: null,
        ]);
    }

    public static function area(Area $a): array
    {
        return array_filter([
            '@type' => 'Article', 'headline' => $a->name.': neighbourhood guide', 'description' => $a->one_liner,
            'image' => self::image($a->hero), 'dateModified' => ($a->last_checked_at ?? $a->updated_at)?->toIso8601String(),
            'publisher' => ['@id' => url('/').'#org'],
            'about' => array_filter([
                '@type' => 'Place', 'name' => $a->name, 'description' => $a->one_liner,
                'geo' => $a->lat ? ['@type' => 'GeoCoordinates', 'latitude' => $a->lat, 'longitude' => $a->lng] : null,
                'containedInPlace' => $a->city ? ['@type' => 'City', 'name' => $a->city] : null,
            ]),
        ]);
    }

    public static function interview(Interview $i): array
    {
        return array_filter([
            '@type' => 'Article', 'headline' => $i->title, 'image' => self::image($i->portrait ?? $i->hero),
            'author' => self::person($i->author), 'datePublished' => $i->published_at?->toIso8601String(),
            'dateModified' => $i->updated_at?->toIso8601String(), 'publisher' => ['@id' => url('/').'#org'],
            'about' => array_filter([
                '@type' => 'Person', 'name' => $i->person->name, 'jobTitle' => $i->person->role,
                'worksFor' => $i->organization ? array_filter(['@type' => 'Organization', 'name' => $i->organization->name, 'url' => $i->organization->website]) : null,
            ]),
        ]);
    }

    public static function development(Development $d): array
    {
        return array_filter([
            '@type' => 'ApartmentComplex', 'name' => $d->name, 'description' => $d->summary, 'url' => $d->official_url ?: $d->url(),
            'address' => $d->address, 'geo' => $d->lat ? ['@type' => 'GeoCoordinates', 'latitude' => $d->lat, 'longitude' => $d->lng] : null,
            'image' => self::image($d->hero),
            'provider' => $d->developer ? ['@type' => 'Organization', 'name' => $d->developer->name] : null,
        ]);
    }

    public static function ranking(RankingList $l): array
    {
        return [
            '@type' => 'Article', 'headline' => $l->title, 'image' => self::image($l->hero), 'author' => self::person($l->author),
            'datePublished' => $l->published_at?->toIso8601String(), 'publisher' => ['@id' => url('/').'#org'],
            'mainEntity' => [
                '@type' => 'ItemList', 'numberOfItems' => $l->entries->count(),
                'itemListElement' => $l->entries->map(fn ($e) => array_filter([
                    '@type' => 'ListItem', 'position' => $e->rank, 'name' => $e->item?->name ?? $e->item?->title ?? $e->label,
                    'url' => $e->item && method_exists($e->item, 'url') ? $e->item->url() : null,
                ]))->values()->all(),
            ],
        ];
    }

    public static function checklist(Checklist $c): array
    {
        return [
            '@type' => 'HowTo', 'name' => $c->title, 'description' => $c->intro,
            'step' => $c->steps->map(fn ($s) => array_filter([
                '@type' => 'HowToStep', 'position' => $s->step_no, 'name' => $s->label,
                'text' => $s->summary ?: $s->article?->excerpt(20), 'url' => $s->article?->url(),
            ]))->values()->all(),
        ];
    }

    public static function profile(Person $p): array
    {
        return ['@type' => 'ProfilePage', 'mainEntity' => array_filter([
            '@type' => 'Person', 'name' => $p->name, 'jobTitle' => $p->role, 'description' => $p->bio, 'image' => self::image($p->photo),
        ])];
    }
}
