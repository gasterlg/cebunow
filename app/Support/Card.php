<?php

namespace App\Support;

use App\Models\Area;
use App\Models\Article;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Media;
use App\Models\RankingList;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;

/** Normalises any content model into what a listing card needs. */
class Card
{
    /** @return array{title:string,url:string,image:?Media,kicker:string,meta:string,blurb:string,partner:bool,checked:mixed} */
    public static function from(Model $m, ?string $why = null): array
    {
        $partner = (bool) ($m->is_sponsored ?? false);
        $checked = $m->last_checked_at ?? null;

        return match (true) {
            $m instanceof Event => [
                'title' => $m->title, 'url' => $m->url(), 'image' => $m->hero,
                'kicker' => trim($m->category->label().($m->area ? ' · '.$m->area->name : '')),
                'meta' => collect([
                    Manila::format($m->start_at),
                    EventCalendar::recurrenceLabel($m->recurrence),
                    $m->whereLabel(),
                    $m->priceLabel(),
                ])->filter()->unique()->implode(' · '),
                'blurb' => $why ?: (string) $m->why_go, 'partner' => $partner, 'checked' => $checked,
            ],
            $m instanceof Interview => [
                'title' => $m->title, 'url' => $m->url(), 'image' => $m->portrait ?? $m->hero,
                'kicker' => trim($m->person->name.($m->person->role ? ', '.$m->person->role : '').($m->organization ? ' · '.$m->organization->name : '')),
                'meta' => $m->series->label(), 'blurb' => $why ?: (string) $m->pull_quote, 'partner' => $partner, 'checked' => null,
            ],
            $m instanceof Venue => [
                'title' => $m->name, 'url' => $m->url(), 'image' => $m->hero,
                'kicker' => trim($m->category->label().($m->area ? ' · '.$m->area->name : '')),
                'meta' => $m->price_level ? str_repeat(config('site.currency'), $m->price_level) : '',
                'blurb' => $why ?: (string) $m->summary, 'partner' => $partner, 'checked' => $checked,
            ],
            $m instanceof Area => [
                'title' => $m->name, 'url' => $m->url(), 'image' => $m->hero,
                'kicker' => (string) $m->city, 'meta' => collect($m->best_for ?? [])->implode(' · '),
                'blurb' => (string) $m->one_liner, 'partner' => false, 'checked' => $checked,
            ],
            $m instanceof Development => [
                'title' => $m->name, 'url' => $m->url(), 'image' => $m->hero,
                'kicker' => trim(($m->developer?->name ?? '').($m->area ? ' · '.$m->area->name : '')),
                'meta' => collect([$m->dev_status->label(), $m->turnover_year ? 'Turnover '.$m->turnover_year : null])->filter()->implode(' · '),
                'blurb' => (string) $m->summary, 'partner' => false, 'checked' => $checked,
            ],
            $m instanceof RankingList => [
                'title' => $m->title, 'url' => $m->url(), 'image' => $m->hero,
                'kicker' => 'Ranking'.($m->edition ? ' · '.$m->edition : ''), 'meta' => $m->method->label(),
                'blurb' => (string) $m->intro, 'partner' => false, 'checked' => $checked,
            ],
            $m instanceof Article => [
                'title' => $m->title, 'url' => $m->url(), 'image' => $m->hero,
                'kicker' => (string) $m->section?->label(),
                'meta' => collect([
                    $m->travel_time ? $m->travel_time : null,
                    $m->cost_per_person_php ? config('site.currency').number_format($m->cost_per_person_php).' pp' : null,
                    $m->verdict?->label(),
                ])->filter()->implode(' · '),
                'blurb' => $why ?: $m->excerpt(24), 'partner' => $partner, 'checked' => $checked,
            ],
            default => ['title' => (string) ($m->title ?? $m->name), 'url' => '#', 'image' => null, 'kicker' => '', 'meta' => '', 'blurb' => '', 'partner' => false, 'checked' => null],
        };
    }
}
