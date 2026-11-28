<x-site-layout title="What’s On in Cebu" description="Hand-picked events, markets, concerts and openings in Cebu this week — chosen by editors who live here.">
<x-site.crumbs :items="['What’s On' => null]" />
<div class="container-site py-6">
    <h1 class="mb-6 font-heading text-3xl font-bold text-sea-900">What’s On in Cebu</h1>
    <section class="mb-10"><div class="mb-3 flex items-end justify-between"><h2 class="s-h2 !mb-0">This week: 5 editor picks</h2><a class="text-sm text-sea-700 hover:underline" href="{{ route('whatson.week') }}">Open →</a></div>
        @if ($week)@include('site.partials.picks', ['set' => $week])@else<p class="text-slate-500">Picks arrive Thursday morning.</p>@endif</section>
    <div class="grid gap-8 lg:grid-cols-3">
        <section class="lg:col-span-2"><div class="mb-3 flex items-end justify-between"><h2 class="s-h2 !mb-0">This weekend</h2><a class="text-sm text-sea-700 hover:underline" href="{{ route('whatson.weekend') }}">Open →</a></div>
            @if ($weekend)@include('site.partials.picks', ['set' => $weekend])@else<p class="text-slate-500">Weekend picks land on Thursday.</p>@endif</section>
        <aside><h2 class="s-h2">Today &amp; tomorrow</h2>
            <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 px-3">@forelse ($today as $o)@include('site.partials.event-row', ['o' => $o])@empty<li class="py-4 text-sm text-slate-500">Nothing listed yet.</li>@endforelse</ul>
            <p class="mt-3 flex flex-wrap gap-2"><a class="s-btn-ghost" href="{{ route('whatson.today') }}">Today</a><a class="s-btn-ghost" href="{{ route('events.index') }}">Full calendar</a></p></aside>
    </div>
    @if ($markets->isNotEmpty())<section class="mt-10"><h2 class="s-h2">Markets &amp; bazaars (recurring)</h2>
        <ul class="grid gap-2 sm:grid-cols-2">@foreach ($markets as $m)<li class="rounded-lg border border-slate-200 p-3"><a class="font-semibold text-sea-900 hover:underline" href="{{ $m->url() }}">{{ $m->title }}</a><p class="text-sm text-slate-600">{{ \App\Support\EventCalendar::recurrenceLabel($m->recurrence) }} · {{ $m->whereLabel() }}</p></li>@endforeach</ul></section>@endif
    @if ($seasonal->isNotEmpty())<section class="mt-10"><h2 class="s-h2">Guides: festivals &amp; seasons</h2>@include('site.partials.grid', ['items' => $seasonal])</section>@endif
    <div class="mt-10"><x-site.newsletter :lists="['this-week']" headline="Get the picks in your inbox every Thursday" /></div>
</div>
</x-site-layout>
