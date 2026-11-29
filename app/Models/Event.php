<?php

namespace App\Models;

use App\Enums\Audience;
use App\Enums\EventCategory;
use App\Enums\EventSource;
use App\Enums\VerificationStatus;
use App\Models\Concerns\IsEditorial;
use App\Support\Manila;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use IsEditorial;

    protected $guarded = [];

    public function url(): string
    {
        return route('events.show', $this->slug);
    }

    public function priceLabel(): string
    {
        if ($this->is_free) {
            return 'Free';
        }
        $c = config('site.currency');
        if ($this->price_min_php && $this->price_max_php && $this->price_max_php != $this->price_min_php) {
            return $c.number_format($this->price_min_php).'–'.number_format($this->price_max_php);
        }
        $p = $this->price_min_php ?? $this->price_max_php;

        return $p ? $c.number_format($p) : '';
    }

    public function whereLabel(): string
    {
        return $this->venue?->name ?? (string) $this->venue_text;
    }

    public function isAllDay(): bool
    {
        return (bool) $this->all_day;
    }

    /** "Saturday 28 November 2026, 8:00pm – 10:00pm", or the date only when all_day. */
    public function whenLabel(): string
    {
        return Manila::whenLabel($this->start_at, $this->end_at, $this->isAllDay());
    }

    /** "Sat 28 Nov, 8:00pm" or "Sun 29 Nov" for lists and cards. */
    public function whenShort(?DateTimeInterface $occurrenceStart = null): string
    {
        return Manila::listWhen($occurrenceStart ?? $this->start_at, $this->isAllDay());
    }

    public function schemaStartDate(): ?string
    {
        $s = Manila::at($this->start_at);
        if (! $s) {
            return null;
        }

        return $this->isAllDay() ? $s->toDateString() : $s->toIso8601String();
    }

    public function schemaEndDate(): ?string
    {
        $e = Manila::at($this->end_at);
        if (! $e) {
            return null;
        }

        return $this->isAllDay() ? $e->toDateString() : $e->toIso8601String();
    }

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'all_day' => 'boolean',
            'recurrence_until' => 'date',
            'category' => EventCategory::class,
            'audience' => Audience::class,
            'source' => EventSource::class,
            'verification_status' => VerificationStatus::class,
            'is_free' => 'boolean',
            'business_brief' => 'boolean',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organizer_id');
    }

    public function requiresCheckedAt(): bool
    {
        return true;
    }

    public function scopeUpcoming(Builder $q): Builder
    {
        return $q->where(fn ($q) => $q->where('start_at', '>=', now()->startOfDay())
            ->orWhere('end_at', '>=', now()));
    }

    public function scopeBetween(Builder $q, $from, $to): Builder
    {
        return $q->where('start_at', '<', $to)->where(fn ($q) => $q->where('end_at', '>=', $from)->orWhere('start_at', '>=', $from));
    }
}
