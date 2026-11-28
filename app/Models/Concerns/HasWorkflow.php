<?php

namespace App\Models\Concerns;

use App\Enums\Status;
use App\Models\RankingList;
use App\Support\PublishBlocked;
use Illuminate\Database\Eloquent\Builder;

/**
 * Editorial state machine + publish gate (spec §16.9).
 * Publishing/scheduling is blocked unless every requirement is met.
 */
trait HasWorkflow
{
    /** Whether last_checked_at must be set before going live. */
    public function requiresCheckedAt(): bool
    {
        return false;
    }

    public function initializeHasWorkflow(): void
    {
        $this->mergeCasts([
            'status' => Status::class,
            'published_at' => 'datetime',
            'last_checked_at' => 'datetime',
            'human_verified' => 'boolean',
        ]);
    }

    public static function bootHasWorkflow(): void
    {
        static::saving(function ($model) {
            $status = $model->status;
            if (! $status instanceof Status) {
                return;
            }

            $model->applySponsorRules();

            if (! $status->isLive()) {
                return;
            }

            $problems = $model->publishProblems();
            if ($problems) {
                throw PublishBlocked::because($problems);
            }

            if ($status === Status::Published && ! $model->published_at) {
                $model->published_at = now();
            }
        });
    }

    /** Hook for models with extra invariants (e.g. rankings can never be sponsored). */
    protected function applySponsorRules(): void
    {
        if ($this instanceof RankingList && $this->is_sponsored) {
            throw PublishBlocked::because(['Ranking lists can never be sponsored.']);
        }
    }

    /** @return list<string> */
    public function publishProblems(): array
    {
        $p = [];

        if (! $this->human_verified) {
            $p[] = 'A human must verify the content (human_verified) before it goes live.';
        }
        if ($this->requiresCheckedAt() && ! $this->last_checked_at) {
            $p[] = 'Set “last checked” before publishing.';
        }
        if ($this->status === Status::Scheduled && ! $this->published_at) {
            $p[] = 'Scheduled content needs a publish date and time.';
        }
        if ($this->is_sponsored) {
            if (! $this->sponsor_id) {
                $p[] = 'Sponsored content needs a sponsor.';
            }
            if (blank($this->disclosure_text)) {
                $p[] = 'Sponsored content needs disclosure text.';
            }
        }
        if ($this->hero_image_id && method_exists($this, 'hero')) {
            $hero = $this->hero;
            if ($hero && (blank($hero->credit) || blank($hero->alt))) {
                $p[] = 'The hero image needs a credit and alt text.';
            }
        }

        return $p;
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where($q->getModel()->getTable().'.status', Status::Published->value)
            ->where($q->getModel()->getTable().'.published_at', '<=', now());
    }

    /** Public: published only. Logged-in staff also see unpublished content (preview). */
    public function scopeVisible(Builder $q): Builder
    {
        return auth()->check() ? $q : $q->published();
    }

    public function isPublished(): bool
    {
        return $this->status === Status::Published && $this->published_at?->isPast();
    }

    public function isStale(): bool
    {
        $days = config('site.stale_days.'.strtolower(class_basename($this)));
        if (! $days || ! $this->last_checked_at) {
            return (bool) $days && $this->requiresCheckedAt();
        }

        return $this->last_checked_at->lt(now()->subDays($days));
    }
}
