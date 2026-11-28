<?php

namespace App\Support;

use App\Models\Event;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Expands events into dated occurrences, including simple weekly recurrences
 * ("weekly:sat,sun") for markets. Days are Manila days.
 */
class EventCalendar
{
    /** @return Collection<int, array{event: Event, start: CarbonImmutable, day: string}> */
    public static function between(CarbonImmutable $from, CarbonImmutable $to, array $filters = []): Collection
    {
        $from = $from->timezone(Manila::tz())->startOfDay();
        $to = $to->timezone(Manila::tz())->endOfDay();

        $q = Event::query()->visible()->with(['venue', 'area']);
        self::applyFilters($q, $filters);

        $out = collect();
        foreach ($q->get() as $e) {
            $start = Manila::at($e->start_at);
            if ($e->recurrence && str_starts_with($e->recurrence, 'weekly:')) {
                $days = collect(explode(',', substr($e->recurrence, 7)))->map(fn ($d) => strtolower(substr(trim($d), 0, 3)));
                $until = $e->recurrence_until ? CarbonImmutable::parse($e->recurrence_until, Manila::tz())->endOfDay() : $to;
                for ($d = $from; $d->lte($to) && $d->lte($until); $d = $d->addDay()) {
                    if ($d->gte($start->startOfDay()) && $days->contains(strtolower($d->format('D')))) {
                        $out->push(['event' => $e, 'start' => $d->setTimeFrom($start), 'day' => $d->toDateString()]);
                    }
                }
            } else {
                $end = Manila::at($e->end_at) ?? $start;
                if ($start->lte($to) && $end->gte($from)) {
                    $out->push(['event' => $e, 'start' => $start, 'day' => $start->toDateString()]);
                }
            }
        }

        return $out->sortBy(fn ($o) => $o['start']->timestamp)->values();
    }

    public static function applyFilters($q, array $f): void
    {
        if (! empty($f['category'])) {
            $q->where('category', $f['category']);
        }
        if (! empty($f['area'])) {
            $q->where('area_id', $f['area']);
        }
        if (! empty($f['free'])) {
            $q->where('is_free', true);
        }
        if (! empty($f['audience'])) {
            $q->where('audience', $f['audience']);
        }
    }

    public static function recurrenceLabel(?string $rule): ?string
    {
        if (! $rule || ! str_starts_with($rule, 'weekly:')) {
            return null;
        }
        $days = collect(explode(',', substr($rule, 7)))->map(fn ($d) => ucfirst(strtolower(substr(trim($d), 0, 3))));

        return 'Every '.$days->implode(' & ');
    }
}
