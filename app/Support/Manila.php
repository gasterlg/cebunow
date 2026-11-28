<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

/** All display of dates uses Asia/Manila; storage stays UTC (spec §16.10). */
class Manila
{
    public static function tz(): string
    {
        return config('site.timezone');
    }

    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(self::tz());
    }

    public static function at(?DateTimeInterface $d): ?CarbonImmutable
    {
        return $d ? CarbonImmutable::instance($d)->timezone(self::tz()) : null;
    }

    public static function format(?DateTimeInterface $d, string $format = 'D j M, g:ia'): string
    {
        return $d ? self::at($d)->format($format) : '';
    }

    /** "Week of 23–29 November" */
    public static function weekLabel(?CarbonImmutable $now = null): string
    {
        $start = ($now ?? self::now())->timezone(self::tz())->startOfWeek();
        $end = $start->addDays(6);

        return $start->month === $end->month
            ? 'Week of '.$start->format('j').'–'.$end->format('j F')
            : 'Week of '.$start->format('j M').' – '.$end->format('j M');
    }

    /**
     * "Saturday 28 November 2026, 8:00pm – 10:00pm", or date-only when no time was given.
     * Midnight in Manila means "no time given" (like Builder::clock) and an end at 23:59 means "until that day".
     */
    public static function whenLabel(?DateTimeInterface $start, ?DateTimeInterface $end = null): string
    {
        $s = self::at($start);
        if (! $s) {
            return '';
        }
        $e = self::at($end);
        $hasTime = fn (CarbonImmutable $t) => ! ($t->format('H:i') === '00:00' || $t->format('H:i') === '23:59');
        $out = $s->format('l j F Y').($hasTime($s) ? ', '.$s->format('g:ia') : '');

        if (! $e) {
            return $out;
        }
        if ($e->isSameDay($s)) {
            return $hasTime($e) && $hasTime($s) ? $out.' – '.$e->format('g:ia') : $out;
        }

        return $out.' – '.$e->format('l j F Y').($hasTime($e) ? ', '.$e->format('g:ia') : '');
    }
}
