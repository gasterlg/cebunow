<x-site-layout title="Events calendar" description="Every verified event in Cebu — filter by date, area and category.">
<x-site.crumbs :items="['Events calendar' => null]" />
<div class="container-site py-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2"><h1 class="font-heading text-3xl font-bold text-sea-900">Events calendar</h1><a href="{{ route('events.submit') }}" class="s-btn-ghost">+ Submit an event (free)</a></div>
    <form method="get" class="mb-6 grid gap-3 rounded-lg bg-sea-50 p-4 sm:grid-cols-2 lg:grid-cols-6">
        <label class="text-xs font-medium">From<input type="date" name="from" value="{{ $from->toDateString() }}" class="s-input mt-1"></label>
        <label class="text-xs font-medium">To<input type="date" name="to" value="{{ $to->toDateString() }}" class="s-input mt-1"></label>
        <label class="text-xs font-medium">Category<select name="category" class="s-input mt-1"><option value="">All</option>@foreach ($categories as $v => $l)<option value="{{ $v }}" @selected(($filters['category'] ?? '') === $v)>{{ $l }}</option>@endforeach</select></label>
        <label class="text-xs font-medium">Area<select name="area" class="s-input mt-1"><option value="">All</option>@foreach ($areas as $id => $n)<option value="{{ $id }}" @selected(($filters['area'] ?? '') == $id)>{{ $n }}</option>@endforeach</select></label>
        <label class="flex items-end gap-2 pb-2 text-sm"><input type="checkbox" name="free" value="1" @checked($filters['free'] ?? false)> Free only</label>
        <div class="flex items-end"><button class="s-btn w-full">Filter</button></div>
    </form>
    @forelse ($days as $day => $list)
        <section class="mb-5"><h2 class="mb-1 text-sm font-bold uppercase tracking-wide text-sea-700">{{ \Carbon\CarbonImmutable::parse($day)->format('l j F') }}</h2>
            <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 px-3">@foreach ($list as $o)@include('site.partials.event-row', ['o' => $o])@endforeach</ul></section>
    @empty<p class="rounded-lg border border-dashed p-8 text-center text-slate-500">No events match. Try widening the dates.</p>@endforelse
</div>
</x-site-layout>
