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

    /** "Sun 29 Nov" or "Sat 28 Nov, 8:00pm" for lists and cards. */
    public static function listWhen(?DateTimeInterface $d, bool $allDay = false): string
    {
        return self::format($d, $allDay ? 'D j M' : 'D j M, g:ia');
    }

    /**
     * "Saturday 28 November 2026, 8:00pm – 10:00pm", or date-only when $allDay is true.
     * Midnight in Manila is a real time unless $allDay is set. An end at 23:59 means "until that day".
     */
    public static function whenLabel(?DateTimeInterface $start, ?DateTimeInterface $end = null, bool $allDay = false): string
    {
        $s = self::at($start);
        if (! $s) {
            return '';
        }
        $e = self::at($end);
        $endIsDayOnly = $allDay || ($e && $e->format('H:i') === '23:59');
        $out = $s->format('l j F Y').($allDay ? '' : ', '.$s->format('g:ia'));

        if (! $e) {
            return $out;
        }
        if ($e->isSameDay($s)) {
            return $endIsDayOnly ? $out : $out.' – '.$e->format('g:ia');
        }

        return $out.' – '.$e->format('l j F Y').($endIsDayOnly ? '' : ', '.$e->format('g:ia'));
    }
}
