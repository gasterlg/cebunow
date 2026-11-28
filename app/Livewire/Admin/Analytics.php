<?php

namespace App\Livewire\Admin;

use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
class Analytics extends Component
{
    #[Url]
    public int $days = 30;

    public function mount(): void
    {
        abort_unless(auth()->user()->canPublish(), 403);
        $this->days = in_array($this->days, [7, 30, 90], true) ? $this->days : 30;
    }

    public function render()
    {
        $from = now(config('site.timezone'))->subDays($this->days - 1)->toDateString();

        $daily = DB::table('page_views')->where('day', '>=', $from)->groupBy('day')->orderBy('day')
            ->selectRaw('day, SUM(views) as views')->pluck('views', 'day');

        // Fill missing days with 0 so the chart has no gaps.
        $series = collect();
        for ($i = $this->days - 1; $i >= 0; $i--) {
            $d = now(config('site.timezone'))->subDays($i)->toDateString();
            $series[$d] = (int) ($daily[$d] ?? 0);
        }

        $subs = Subscription::query()->where('created_at', '>=', now()->subDays($this->days));

        return view('livewire.admin.analytics', [
            'title' => 'Analytics',
            'series' => $series,
            'max' => max(1, $series->max()),
            'total' => $series->sum(),
            'top' => DB::table('page_views')->where('day', '>=', $from)->groupBy('path')->orderByDesc('v')->limit(20)
                ->selectRaw('path, SUM(views) as v')->get(),
            'signupsBySource' => (clone $subs)->whereNotNull('confirmed_at')->get()
                ->groupBy(fn ($s) => $s->source_page ? '/'.ltrim((string) parse_url($s->source_page, PHP_URL_PATH), '/') : '(unknown)')
                ->map->count()->sortDesc()->take(15),
            'signupsByList' => (clone $subs)->whereNotNull('confirmed_at')->get()->groupBy(fn ($s) => $s->list->label())->map->count(),
            'pending' => (clone $subs)->whereNull('confirmed_at')->count(),
            'totals' => [
                'subscribers' => Subscription::whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->count(),
            ],
        ]);
    }
}
