<?php

namespace App\Livewire\Admin;

use App\Admin\Resources\AreaResource;
use App\Admin\Resources\ArticleResource;
use App\Admin\Resources\DevelopmentResource;
use App\Admin\Resources\EventResource;
use App\Admin\Resources\RankingListResource;
use App\Admin\Resources\VenueResource;
use App\Enums\CheckMethod;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * The VA's Wednesday queue (spec §16.9): everything live, oldest "last checked" first.
 * With "stale only" on, it doubles as the stale-content report.
 */
#[Layout('layouts.admin')]
class VerificationQueue extends Component
{
    /** @var array<string, class-string<\App\Admin\Resource>> */
    public const TYPES = [
        'venues' => VenueResource::class, 'events' => EventResource::class, 'developments' => DevelopmentResource::class,
        'areas' => AreaResource::class, 'lists' => RankingListResource::class, 'articles' => ArticleResource::class,
    ];

    #[Url]
    public string $type = 'venues';

    #[Url]
    public bool $staleOnly = true;

    public string $method = 'phone';

    public function mount(): void
    {
        abort_unless(auth()->check(), 403);
        if (! isset(self::TYPES[$this->type])) {
            $this->type = 'venues';
        }
    }

    /** @return class-string<\App\Admin\Resource> */
    protected function resource(): string
    {
        return self::TYPES[$this->type] ?? VenueResource::class;
    }

    public static function thresholdDays(string $type): int
    {
        return (int) config('site.stale_days.'.match ($type) {
            'lists' => 'article', 'areas' => 'development', default => rtrim($type, 's'),
        }, 90);
    }

    public function markChecked(int $id): void
    {
        $r = $this->resource();
        $model = $r::query()->findOrFail($id);
        // Re-checking is the VA's core job and does not change content, so any role that may open the type may do it.
        abort_unless($r::allows(auth()->user()), 403);

        // Verification is a fact-check, not a publish: it does not go through the publish gate.
        $attrs = ['last_checked_at' => now()];
        if ($this->type === 'venues') {
            $attrs += ['verified' => true, 'check_method' => CheckMethod::from($this->method)->value];
        }
        if ($this->type === 'events') {
            $attrs += ['verification_status' => 'verified'];
        }
        if (method_exists($model, 'checker')) {
            $attrs['checked_by'] = auth()->id();
        }
        $model->forceFill($attrs)->saveQuietly();
        $model->revisions()->create(['user_id' => auth()->id(), 'changes' => ['last_checked_at' => ['from' => null, 'to' => (string) now()]]]);
    }

    public function render()
    {
        $r = $this->resource();
        abort_unless($r::allows(auth()->user()), 403);

        $days = self::thresholdDays($this->type);
        $cutoff = now()->subDays($days);
        $dateCol = $this->type === 'articles' ? 'COALESCE(last_checked_at, published_at)' : 'last_checked_at';

        $q = $r::query()->where('status', Status::Published->value);
        if ($this->type === 'events') {
            $q->where(fn ($q) => $q->where('start_at', '>=', now())->orWhereNotNull('recurrence'));
        }
        if ($this->staleOnly) {
            $q->whereRaw("($dateCol IS NULL OR $dateCol < ?)", [$cutoff]);
        }
        $q->orderByRaw("$dateCol IS NOT NULL")->orderByRaw("$dateCol ASC");

        $counts = [];
        foreach (self::TYPES as $key => $res) {
            if (! $res::allows(auth()->user())) {
                continue;
            }
            $col = $key === 'articles' ? 'COALESCE(last_checked_at, published_at)' : 'last_checked_at';
            $cq = $res::query()->where('status', Status::Published->value)
                ->whereRaw("($col IS NULL OR $col < ?)", [now()->subDays(self::thresholdDays($key))]);
            if ($key === 'events') {
                $cq->where(fn ($q) => $q->where('start_at', '>=', now())->orWhereNotNull('recurrence'));
            }
            $counts[$key] = $cq->count();
        }

        return view('livewire.admin.verification-queue', [
            'res' => $r, 'rows' => $q->limit(100)->get(), 'days' => $days, 'counts' => $counts,
            'methods' => CheckMethod::options(), 'title' => 'Verification queue',
            'types' => array_filter(self::TYPES, fn ($res) => $res::allows(auth()->user())),
        ]);
    }

    public function ageLabel(Model $m): string
    {
        $d = $this->type === 'articles' ? ($m->last_checked_at ?? $m->published_at) : $m->last_checked_at;

        return $d ? $d->diffForHumans() : 'never checked';
    }
}
