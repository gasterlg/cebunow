<?php

namespace App\Support;

use App\Enums\PickSetType;
use App\Enums\Status;
use App\Models\PickSet;
use Carbon\CarbonImmutable;

/** Spec §16.3(c): the homepage is stale if this week's PickSet isn't live by Thursday 07:00 Manila. */
class HomepageStatus
{
    public static function weekStart(?CarbonImmutable $now = null): CarbonImmutable
    {
        return ($now ?? CarbonImmutable::now())->timezone(config('site.timezone'))->startOfWeek();
    }

    public static function deadline(?CarbonImmutable $now = null): CarbonImmutable
    {
        [$h, $m] = explode(':', config('site.publish_time'));

        return self::weekStart($now)->addDays(config('site.publish_day') - 1)->setTime((int) $h, (int) $m);
    }

    public static function isStale(?CarbonImmutable $now = null): bool
    {
        $now = ($now ?? CarbonImmutable::now())->timezone(config('site.timezone'));
        if ($now->lt(self::deadline($now))) {
            return false;
        }

        return ! PickSet::query()
            ->where('type', PickSetType::Week->value)
            ->whereDate('week_start', self::weekStart($now)->toDateString())
            ->where('status', Status::Published->value)
            ->where('published_at', '<=', now())
            ->exists();
    }
}
