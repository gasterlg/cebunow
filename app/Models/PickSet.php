<?php

namespace App\Models;

use App\Enums\PickSetType;
use App\Enums\Status;
use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\HasWorkflow;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PickSet extends Model
{
    use HasRevisions, HasWorkflow;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => PickSetType::class,
            'week_start' => 'date',
            'publish_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $set) {
            if ($set->status === Status::Scheduled && ! $set->published_at) {
                $set->published_at = $set->publish_at ?? static::defaultPublishAt($set->week_start);
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(PickSetItem::class)->orderBy('position');
    }

    public function requiresCheckedAt(): bool
    {
        return true;
    }

    public function maxItems(): int
    {
        return match ($this->type) {
            PickSetType::Week => 5,
            PickSetType::Weekend => 6,
            default => 8,
        };
    }

    /** Default go-live time: Thursday 07:00 Asia/Manila of the week the set belongs to. */
    public static function defaultPublishAt(CarbonImmutable|\DateTimeInterface $weekStart): CarbonImmutable
    {
        $tz = config('site.timezone');
        [$h, $m] = explode(':', config('site.publish_time'));

        return CarbonImmutable::parse($weekStart->format('Y-m-d'), $tz)
            ->startOfWeek()->addDays(config('site.publish_day') - 1)->setTime((int) $h, (int) $m)->utc();
    }

    public function publishProblems(): array
    {
        $p = [];
        if (! $this->human_verified) {
            $p[] = 'A human must verify the picks before they go live.';
        }
        if (! $this->last_checked_at) {
            $p[] = 'Set “last checked” before publishing.';
        }
        if ($this->exists && $this->items()->count() === 0) {
            $p[] = 'Add at least one pick.';
        }

        return $p;
    }

    /** Current published set of a type for the week containing $date (Mon–Sun, Manila). */
    public static function currentFor(PickSetType $type, ?\DateTimeInterface $now = null): ?self
    {
        $now = CarbonImmutable::instance($now ?? now())->timezone(config('site.timezone'));

        return static::query()->where('type', $type->value)
            ->where('status', 'published')->where('published_at', '<=', now())
            ->where('week_start', '<=', $now->toDateString())
            ->orderByDesc('week_start')->first();
    }
}
