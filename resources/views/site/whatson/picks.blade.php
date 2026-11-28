<x-site-layout :title="$heading" :description="$heading.' — hand-picked, with times, venues and prices.'">
<x-site.crumbs :items="['What’s On' => route('whatson.hub'), $type === 'week' ? 'This week' : 'This weekend' => null]" />
<div class="container-site py-6">
    <h1 class="mb-1 font-heading text-3xl font-bold text-sea-900">{{ $heading }}</h1>
    @if ($set)<p class="mb-6 text-sm text-slate-500">{{ \App\Support\Manila::weekLabel(\Carbon\CarbonImmutable::parse($set->week_start)) }}</p>@endif
    @if ($set)@include('site.partials.picks', ['set' => $set])@else<p class="rounded-lg border border-dashed p-6 text-slate-500">Nothing published yet — picks arrive Thursday morning.</p>@endif
    @if (! empty($occurrences) && $occurrences->isNotEmpty())
        <h2 class="s-h2 mt-10">Everything on this weekend</h2>
        <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 px-3">
            @foreach ($occurrences as $o)<li class="py-1"><span class="block pt-2 text-xs font-semibold uppercase text-slate-400">{{ $o['start']->format('l j M') }}</span><ul>@include('site.partials.event-row', ['o' => $o])</ul></li>@endforeach
        </ul>
    @endif
</div>
</x-site-layout>
