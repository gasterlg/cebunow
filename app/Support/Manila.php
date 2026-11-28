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
}
