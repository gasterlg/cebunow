<div>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="adm-h1">Analytics</h1>
        <div class="flex gap-1">@foreach ([7, 30, 90] as $d)<button wire:click="$set('days', {{ $d }})" @class(['a-btn', 'a-btn-primary' => $days === $d])>{{ $d }} days</button>@endforeach</div>
    </div>
    <p class="mb-4 text-xs text-slate-500">First-party counts: cookie-less, no IP stored, staff, bots and visitors sending “Do Not Track” are excluded. Treat as a floor, not an exact figure.</p>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="a-card p-4"><p class="text-xs uppercase text-slate-500">Page views ({{ $days }} d)</p><p class="text-3xl font-bold">{{ number_format($total) }}</p></div>
        <div class="a-card p-4"><p class="text-xs uppercase text-slate-500">Active subscribers</p><p class="text-3xl font-bold">{{ number_format($totals['subscribers']) }}</p></div>
        <div class="a-card p-4"><p class="text-xs uppercase text-slate-500">Confirmed signups ({{ $days }} d)</p><p class="text-3xl font-bold">{{ $signupsByList->sum() }}</p><p class="text-xs text-slate-500">{{ $pending }} awaiting confirmation</p></div>
    </div>

    <section class="a-card mb-6 p-4">
        <h2 class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">Page views per day</h2>
        <div class="flex h-32 items-end gap-px" role="img" aria-label="Bar chart of daily page views">
            @foreach ($series as $day => $n)<div class="flex-1 rounded-t bg-sky-600" style="height: {{ max(2, round($n / $max * 100)) }}%" title="{{ $day }}: {{ $n }}"></div>@endforeach
        </div>
        <div class="mt-1 flex justify-between text-xs text-slate-400"><span>{{ $series->keys()->first() }}</span><span>{{ $series->keys()->last() }}</span></div>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="a-card p-4"><h2 class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">Top pages</h2>
            <table class="w-full text-sm"><tbody class="divide-y divide-slate-100">@forelse ($top as $r)<tr><td class="py-1.5 pr-2"><a class="text-sky-800 hover:underline" target="_blank" href="{{ url($r->path) }}">{{ $r->path }}</a></td><td class="py-1.5 text-right tabular-nums">{{ number_format($r->v) }}</td></tr>@empty<tr><td class="py-4 text-slate-500">No data yet.</td></tr>@endforelse</tbody></table></section>
        <section class="a-card p-4"><h2 class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">Signups by source page</h2>
            <table class="w-full text-sm"><tbody class="divide-y divide-slate-100">@forelse ($signupsBySource as $src => $n)<tr><td class="py-1.5 pr-2">{{ $src }}</td><td class="py-1.5 text-right tabular-nums">{{ $n }}</td></tr>@empty<tr><td class="py-4 text-slate-500">No confirmed signups in this period.</td></tr>@endforelse</tbody></table>
            @if ($signupsByList->isNotEmpty())<p class="mt-3 text-xs text-slate-500">By list: {{ $signupsByList->map(fn ($n, $l) => "$l: $n")->implode(' · ') }}</p>@endif</section>
    </div>
</div>
