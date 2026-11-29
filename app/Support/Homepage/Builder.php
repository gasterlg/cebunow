<?php

namespace App\Support\Homepage;

use App\Enums\ChecklistTrack;
use App\Enums\DevelopmentStatus;
use App\Enums\PickSetType;
use App\Enums\RankingMethod;
use App\Enums\Section;
use App\Enums\TripVerdict;
use App\Enums\VenueCategory;
use App\Models\Area;
use App\Models\Article;
use App\Models\Checklist;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Media;
use App\Models\PickSet;
use App\Models\RankingList;
use App\Models\Venue;
use App\Support\Card;
use App\Support\EventCalendar;
use App\Support\Manila;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Builds the homepage content from the database, in exactly the shape of Sample::all().
 *
 * Rules:
 *  - Only visible content (published, or anything for logged-in staff = preview).
 *  - Lists that have nothing to show come back empty; the partials render an empty state.
 *    No [bracketed] placeholder text ever reaches the public page.
 *  - Fixed editorial copy (headings, first-week steps, neighbourhood names) comes from Sample
 *    and is only replaced when the database has the real thing.
 *  - Optional keys: 'url' and 'image' (Media) on any item; partials fall back when absent.
 */
class Builder
{
    private CarbonImmutable $now;

    /** @var array<string, mixed> */
    private array $copy;

    public function __construct(?CarbonImmutable $now = null)
    {
        $this->now = ($now ?? Manila::now())->timezone(Manila::tz());
        $this->copy = Sample::all();
    }

    /** @return array<string, mixed> */
    public static function build(?CarbonImmutable $now = null): array
    {
        return (new self($now))->all();
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        return [
            'hero' => $this->hero(),
            'newsletter' => $this->copy['newsletter'],
            'weekend' => $this->weekend(),
            'builders' => $this->builders(),
            'first_week' => $this->firstWeek(),
            'eat_trips' => $this->eatTrips(),
            'developments' => $this->developments(),
            'brief' => $this->brief(),
            'business_events' => $this->businessEvents(),
        ];
    }

    // ── Block 2: this week's 5 picks + today & tomorrow ─────────────────────────────

    private function hero(): array
    {
        $c = $this->copy['hero'];

        // The editor's published picks for this week; if there are none yet, the next upcoming events.
        $picks = $this->pickSetItems(PickSetType::Week)->take(5);
        if ($picks->isEmpty()) {
            $picks = $this->datedFirst($this->occurrences($this->now, $this->now->addDays(6)), $this->now)
                ->unique(fn ($o) => $o['event']->id)->take(5)
                ->map(fn ($o) => ['model' => $o['event'], 'why' => null, 'start' => $o['start']])->values();
        }

        $cards = $picks->map(fn ($p) => $this->pick($p['model'], $p['why'], $p['start'] ?? null))->values();
        $first = $cards->shift();

        return [
            'eyebrow' => $c['eyebrow'],
            'title' => $c['title'],
            'intro' => $c['intro'],
            'feature' => $first ? [
                'url' => $first['url'],
                'badge' => 'Pick 1'.($first['cat'] ? ' · '.$first['cat'] : ''),
                'credit' => $first['image']?->credit ? 'Photo: '.$first['image']->credit : null,
                'image' => $first['image'],
                'meta' => $first['meta'],
                'title' => $first['title'],
                'blurb' => $first['blurb'],
                'checked' => $first['checked'],
            ] : null,
            'picks' => $cards->values()->map(fn ($p, $i) => $p + ['tone' => $i % 4 + 1])->all(),
            'today' => $this->today(),
        ];
    }

    /** Dated things still to come today/tomorrow first, then long runs that are on right now. */
    private function today(): array
    {
        $occ = $this->occurrences($this->now, $this->now->addDay());

        $upcoming = $occ->filter(fn ($o) => $o['start']->gte($this->now->subMinutes(30)))
            ->map(fn ($o) => $o + ['when' => trim(($o['start']->isSameDay($this->now) ? '' : 'Tmrw ').$this->clock($o['start'], 'H:i', $o['event']->isAllDay())) ?: 'Today']);
        // Only runs with a stated end time count as "on now"; a start time alone says nothing about duration.
        $onNow = $occ->filter(fn ($o) => $o['start']->lt($this->now->subMinutes(30)) && ! $o['event']->recurrence
                && Manila::at($o['event']->end_at)?->gte($this->now))
            ->sortBy(fn ($o) => $o['event']->end_at->timestamp)
            ->map(fn ($o) => $o + ['when' => 'On now']);

        return $upcoming->concat($onNow)->unique(fn ($o) => $o['event']->id)->take(6)
            ->map(fn ($o) => [
                'when' => $o['when'],
                'title' => $o['event']->title,
                'venue' => $this->place($o['event']),
                'url' => $o['event']->url(),
            ])->values()->all();
    }

    /** One pick card (feature or small) from any content model. */
    private function pick(Model $m, ?string $why, ?CarbonImmutable $start): array
    {
        if ($m instanceof Event) {
            return [
                'cat' => $m->category->label(),
                'title' => $m->title,
                'meta' => collect([$m->area?->name, $this->eventWhen($m, $start), $m->priceLabel()])->filter()->implode(' · '),
                'blurb' => $why ?: (string) $m->why_go,
                'url' => $m->url(),
                'image' => $m->hero,
                'checked' => $this->checked($m),
            ];
        }

        $card = Card::from($m, $why);

        return [
            'cat' => trim(explode(' · ', $card['kicker'])[0]),
            'title' => $card['title'],
            'meta' => $card['meta'] ?: $card['kicker'],
            'blurb' => $card['blurb'],
            'url' => $card['url'],
            'image' => $card['image'],
            'checked' => $this->checked($m),
        ];
    }

    // ── Block 4: this weekend + new & noteworthy ────────────────────────────────────

    private function weekend(): array
    {
        $c = $this->copy['weekend'];

        // Friday–Sunday of the current week; from today if we're already in it.
        $fri = $this->now->startOfWeek()->addDays(4);
        $from = $this->now->gt($fri) ? $this->now : $fri;
        $occ = $this->occurrences($from, $fri->addDays(2));

        // Editor's weekend picks, minus any event that isn't actually on this weekend.
        $picked = $this->pickSetItems(PickSetType::Weekend)
            ->filter(fn ($p) => ! $p['model'] instanceof Event || $occ->contains(fn ($o) => $o['event']->is($p['model'])));
        $rows = $picked->isNotEmpty()
            ? $picked->map(function ($p) use ($occ) {
                $start = $p['model'] instanceof Event ? $occ->first(fn ($o) => $o['event']->is($p['model']))['start'] : null;

                return ['model' => $p['model'], 'start' => $start];
            })
            // Dated events first, then long runs; recurring markets get their own row below.
            : $this->datedFirst($occ->reject(fn ($o) => $o['event']->recurrence), $from)
                ->unique(fn ($o) => $o['event']->id)->take(6)
                ->map(fn ($o) => ['model' => $o['event'], 'start' => $o['start']]);

        $items = $rows->map(fn ($r) => $this->weekendRow($r['model'], $r['start'], $from))->values()->all();
        $items[] = $c['items'][array_key_last($c['items'])]; // "Weekly · Recurring markets" link row

        return [
            'title' => $c['title'],
            'sub' => $c['sub'],
            'items' => $items,
            'new_title' => $c['new_title'],
            'new_sub' => $c['new_sub'],
            'openings' => $this->openings(),
        ];
    }

    private function weekendRow(Model $m, ?CarbonImmutable $start, CarbonImmutable $from): array
    {
        if ($m instanceof Event) {
            // A run that began before the weekend (an exhibit, a fair) is on every day of it.
            $running = $start && $start->lt($from->startOfDay());
            $end = Manila::at($m->end_at);

            return [
                'day' => $running ? 'Ongoing' : ($start?->format('D') ?? ''),
                'title' => $m->title,
                'meta' => collect([
                    $this->place($m),
                    $running ? ($end ? 'Until '.$end->format('j M') : null) : ($start ? $this->clock($start, allDay: $m->isAllDay()) : null),
                ])->filter()->implode(' · '),
                'price' => $m->priceLabel(),
                'url' => $m->url(),
            ];
        }

        $card = Card::from($m);

        return ['day' => '', 'title' => $card['title'], 'meta' => $card['kicker'], 'price' => '', 'url' => $card['url']];
    }

    private function openings(): array
    {
        $venues = Venue::visible()->where('is_new_opening', true)->with(['area', 'hero'])->latest('published_at')->take(3)->get();
        $articles = Article::visible()->where('is_new_opening', true)->with(['hero', 'venue.area'])->latest('published_at')->take(3)->get();

        return $venues->concat($articles)
            ->sortByDesc(fn ($m) => $m->published_at?->timestamp ?? 0)->take(3)->values()
            ->map(function (Model $m, $i) {
                $venue = $m instanceof Venue ? $m : $m->venue;

                return [
                    'name' => $m instanceof Venue ? $m->name : $m->title,
                    'meta' => collect([
                        $venue?->area?->name,
                        $venue?->opened_on ? 'Opened '.$venue->opened_on->format('j M') : null,
                    ])->filter()->implode(' · '),
                    'tone' => $i % 4 + 1,
                    'checked' => $this->checked($m),
                    'url' => $m->url(),
                    'image' => $m->hero,
                ];
            })->all();
    }

    // ── Block 5: Builders of Cebu ───────────────────────────────────────────────────

    private function builders(): array
    {
        $c = $this->copy['builders'];

        $interviews = Interview::visible()->with(['person.photo', 'organization', 'portrait'])
            ->orderByDesc('is_featured')->latest('published_at')->take(4)->get();
        $top = $interviews->shift();

        return [
            'eyebrow' => $c['eyebrow'],
            'feature' => $top ? [
                'quote' => $top->pull_quote ? '“'.trim($top->pull_quote, ' "“”').'”' : $top->title,
                'name' => $top->person->name,
                'role' => $this->role($top),
                'url' => $top->url(),
                'credit' => $top->portrait?->credit ? 'Portrait: '.$top->portrait->credit : null,
                'image' => $top->portrait,
            ] : null,
            'recent' => $interviews->values()->map(fn (Interview $iv, $i) => [
                'name' => $iv->person->name,
                'role' => $this->role($iv),
                'tone' => $i % 4 + 1,
                'url' => $iv->url(),
                'image' => $iv->person->photo ?? $iv->portrait,
            ])->all(),
        ];
    }

    private function role(Interview $iv): string
    {
        return collect([$iv->person->role, $iv->organization?->name])->filter()->implode(', ');
    }

    // ── Block 6: first week + neighbourhoods ────────────────────────────────────────

    private function firstWeek(): array
    {
        $c = $this->copy['first_week'];
        $checklists = Checklist::with(['steps' => fn ($q) => $q->orderBy('step_no'), 'steps.article'])->get()
            ->keyBy(fn (Checklist $cl) => $cl->track->value);

        $tracks = [];
        foreach (['visit' => ChecklistTrack::Visiting, 'move' => ChecklistTrack::MovingHere] as $key => $track) {
            $steps = $checklists->get($track->value)?->steps ?? collect();
            if ($steps->isEmpty()) {
                continue;
            }
            $tracks[$key] = [
                'label' => $c['tracks'][$key]['label'],
                'steps' => $steps->map(fn ($s) => [
                    'label' => $s->label,
                    'note' => (string) $s->summary,
                    'url' => $s->article?->isPublished() ? $s->article->url() : null,
                ])->all(),
            ];
        }

        $areas = Area::visible()->where('featured_on_home', true)->orderBy('sort_order')->take(8)->get();

        return [
            'title' => $c['title'],
            'sub' => $this->firstWeekSub($tracks),
            'url' => $c['url'],
            'tracks' => $tracks,
            'areas_title' => $c['areas_title'],
            'areas_sub' => $c['areas_sub'],
            'areas' => $areas->isEmpty() ? $c['areas'] : $areas->values()->map(fn (Area $a, $i) => [
                'name' => $a->name,
                'best' => $a->best_for[0] ?? (string) $a->one_liner,
                'bar' => $i % 2 ? 'mango' : 'sea',
                'url' => $a->url(),
            ])->all(),
        ];
    }

    // ── Block 7: ranked lists + day trips ───────────────────────────────────────────

    private function eatTrips(): array
    {
        $c = $this->copy['eat_trips'];

        $lists = RankingList::visible()->with('hero')->latest('published_at')->take(3)->get()
            ->values()->map(fn (RankingList $l, $i) => [
                'title' => $l->title,
                'meta' => match ($l->method) {
                    RankingMethod::Tested => 'Ranked, tested first-hand',
                    RankingMethod::Panel => 'Ranked by a panel',
                    RankingMethod::ReaderNominations => 'Reader nominations',
                }.($l->edition ? ' · '.$l->edition : ''),
                'tone' => $i % 4 + 1,
                'url' => $l->url(),
                'image' => $l->hero,
            ]);

        if ($lists->count() < 3) {
            $articles = Article::visible()->where('section', Section::EatDrink->value)
                ->with('hero')->latest('published_at')->take(3 - $lists->count())->get();
            $lists = $lists->concat($articles->values()->map(fn (Article $a, $i) => [
                'title' => $a->title,
                'meta' => $a->dek ?: $a->section->label(),
                'tone' => ($lists->count() + $i) % 4 + 1,
                'url' => $a->url(),
                'image' => $a->hero,
            ]))->values();
        }

        $trips = Article::visible()->where('section', Section::DayTrips->value)
            ->latest('published_at')->take(4)->get();

        return [
            'lists_title' => $c['lists_title'],
            'lists' => $lists->all(),
            'trips_title' => $c['trips_title'],
            'trips' => $trips->map(fn (Article $a) => [
                'name' => $a->title,
                'time' => (string) $a->travel_time,
                'cost' => $a->cost_per_person_php ? config('site.currency').number_format($a->cost_per_person_php).' / person' : '',
                'verdict' => match ($a->verdict) {
                    TripVerdict::YesEasily => 'Yes, easily',
                    TripVerdict::TightButYes => 'Tight but yes',
                    TripVerdict::StayOvernight => 'Stay overnight',
                    default => null,
                },
                'kind' => match ($a->verdict) {
                    TripVerdict::YesEasily => 'yes',
                    TripVerdict::TightButYes => 'tight',
                    TripVerdict::StayOvernight => 'stay',
                    default => 'guide',
                },
                'url' => $a->url(),
            ])->all(),
        ];
    }

    // ── Block 8: developments + living guides ───────────────────────────────────────

    private function developments(): array
    {
        $c = $this->copy['developments'];

        $rows = Development::visible()->with(['developer', 'area'])->latest('published_at')->take(4)->get();
        $guides = Article::visible()->where('is_pinned', true)
            ->whereIn('section', [Section::Living->value, Section::MoneyWork->value, Section::Property->value])
            ->latest('published_at')->take(5)->get();

        return [
            'title' => $c['title'],
            'sub' => $c['sub'],
            'rows' => $rows->map(fn (Development $d) => [
                'name' => $d->name,
                'developer' => (string) $d->developer?->name,
                'area' => $d->area?->city ?? (string) $d->area?->name,
                'status' => $d->dev_status->label(),
                'year' => $d->turnover_year
                    ?? (in_array($d->dev_status, [DevelopmentStatus::Rfo, DevelopmentStatus::Completed], true) ? 'Now' : '—'),
                'url' => $d->url(),
            ])->all(),
            'guides_title' => $c['guides_title'],
            'guides' => $guides->isEmpty()
                ? $c['guides']
                : $guides->map(fn (Article $a) => ['title' => $a->title, 'url' => $a->url()])->all(),
            'guides_note' => $c['guides_note'],
        ];
    }

    // ── Block 10: business events ───────────────────────────────────────────────────

    private function businessEvents(): array
    {
        return [
            'title' => $this->copy['business_events']['title'],
            'items' => $this->occurrences($this->now, $this->now->addDays(45), ['audience' => 'business'])
                ->take(3)->map(fn ($o) => [
                    'mon' => strtoupper($o['start']->format('M')),
                    'day' => $o['start']->format('j'),
                    'title' => $o['event']->title,
                    'meta' => collect([$o['event']->organizer?->name, $o['event']->whereLabel()])->filter()->implode(' · '),
                    'url' => $o['event']->url(),
                ])->values()->all(),
        ];
    }

    // ── Helpers ─────────────────────────────────────────────────────────────────────

    /** Visible items of the current published pick set, in order. @return Collection<int, array{model: Model, why: ?string}> */
    private function pickSetItems(PickSetType $type): Collection
    {
        // Only this week's set: last week's picks under "This week in Cebu" would be wrong (see HomepageStatus).
        $set = PickSet::currentFor($type, $this->now);
        if (! $set || $set->week_start->toDateString() !== $this->now->startOfWeek()->toDateString()) {
            return collect();
        }

        return $set->items()->with('item')->get()
            ->filter(fn ($i) => $i->item && (auth()->check() || ! method_exists($i->item, 'isPublished') || $i->item->isPublished()))
            ->reject(fn ($i) => $i->item instanceof Event && $this->isOver($i->item))
            ->map(fn ($i) => ['model' => $i->item->loadMissing($this->relationsFor($i->item)), 'why' => $i->why_go])
            ->values();
    }

    private function relationsFor(Model $m): array
    {
        return match (true) {
            $m instanceof Event => ['venue', 'area', 'hero'],
            $m instanceof Venue, $m instanceof Development => ['area', 'hero'],
            $m instanceof Interview => ['person', 'organization', 'portrait'],
            default => method_exists($m, 'hero') ? ['hero'] : [],
        };
    }

    private function occurrences(CarbonImmutable $from, CarbonImmutable $to, array $filters = []): Collection
    {
        $occ = EventCalendar::between($from, $to, $filters);
        $occ->pluck('event')->unique('id')->each->loadMissing(['hero', 'organizer']);

        return $occ;
    }

    /** "Every Sat & Sun", "Until 6 Jan" (long runs), "Fri–Sun", or "Sat 7pm". */
    private function eventWhen(Event $e, ?CarbonImmutable $start): string
    {
        if ($label = EventCalendar::recurrenceLabel($e->recurrence)) {
            return $label;
        }
        $start = Manila::at($e->start_at);
        $end = Manila::at($e->end_at);

        return match (true) {
            $end && ($start->lt($this->now->startOfDay()) || $start->diffInDays($end) >= 6) => 'Until '.$end->format('j M'),
            $end && ! $end->isSameDay($start) => $start->format('D').'–'.$end->format('D'),
            default => trim($start->format('D').' '.$this->clock($start, allDay: $e->isAllDay())),
        };
    }

    /** Occurrences starting from $from onwards first (by time), then runs that began earlier. */
    private function datedFirst(Collection $occ, CarbonImmutable $from): Collection
    {
        return $occ->sortBy(fn ($o) => [$o['start']->lt($from->startOfDay()) ? 1 : 0, $o['start']->timestamp])->values();
    }

    private function isOver(Event $e): bool
    {
        $last = $e->recurrence
            ? ($e->recurrence_until ? CarbonImmutable::parse($e->recurrence_until->toDateString(), Manila::tz())->endOfDay() : null)
            : (Manila::at($e->end_at) ?? Manila::at($e->start_at)->endOfDay());

        return $last !== null && $last->lt($this->now);
    }

    private function place(Event $e): string
    {
        return collect([$e->whereLabel(), $e->area?->name])->filter()->unique()->implode(' · ');
    }

    /** "7pm" / "7:30pm"; empty when the event is date-only. Midnight is a real time unless $allDay. */
    private function clock(CarbonImmutable $t, ?string $format = null, bool $allDay = false): string
    {
        if ($allDay) {
            return '';
        }

        return $t->format($format ?? ($t->minute ? 'g:ia' : 'ga'));
    }

    private function checked(Model $m): ?string
    {
        $at = $m->last_checked_at ?? null;

        return $at ? 'Checked on '.Manila::format($at, 'j M') : null;
    }

    /** @param array<string, array{steps: array<int, mixed>}> $tracks */
    private function firstWeekSub(array $tracks): string
    {
        $visit = count($tracks['visit']['steps'] ?? []);
        $move = count($tracks['move']['steps'] ?? []);

        if ($visit === 0 && $move === 0) {
            return 'Checklists for your first week are on the way.';
        }
        if ($move === 0) {
            return $this->stepsPhrase($visit)." if you're visiting, in order.";
        }
        if ($visit === 0) {
            return $this->stepsPhrase($move)." if you're moving here, in order.";
        }
        if ($visit === $move) {
            return 'Pick your track. '.$this->stepsPhrase($visit).', in order.';
        }

        return 'Pick your track. '.$this->stepsPhrase($visit)." if you're visiting, "
            .Str::lower($this->stepsPhrase($move))." if you're moving here.";
    }

    private function stepsPhrase(int $n): string
    {
        $words = [0 => 'No', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten'];
        $word = $words[$n] ?? (string) $n;

        return $n === 1 ? 'One step' : $word.' steps';
    }

    private function brief(): array
    {
        $c = $this->copy['brief'];
        $present = Venue::visible()->toBase()->distinct()->pluck('category');
        $categories = [];
        foreach (VenueCategory::cases() as $cat) {
            if ($present->contains($cat->value)) {
                $categories[$cat->value] = Str::plural($cat->label());
            }
        }

        if ($categories) {
            $labels = array_map(fn ($label) => Str::lower($label), array_values($categories));
            $list = match (count($labels)) {
                1 => $labels[0],
                2 => $labels[0].' and '.$labels[1],
                default => implode(', ', array_slice($labels, 0, -1)).' and '.$labels[count($labels) - 1],
            };
            $c['dir_sub'] = 'Find '.$list.'. Every listing is verified by a person.';
        }

        $c['dir_categories'] = $categories;

        return $c;
    }
}
