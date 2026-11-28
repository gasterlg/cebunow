<x-site-layout title="Today & tomorrow in Cebu" description="What’s on in Cebu today and tomorrow, with times and venues.">
<x-site.crumbs :items="['What’s On' => route('whatson.hub'), 'Today & tomorrow' => null]" />
<div class="container-site py-6">
    <h1 class="mb-6 font-heading text-3xl font-bold text-sea-900">Today &amp; tomorrow</h1>
    @foreach (['Today' => $today, 'Tomorrow' => $tomorrow] as $label => $list)
        <h2 class="s-h2 mt-6">{{ $label }}</h2>
        <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 px-3">@forelse ($list as $o)@include('site.partials.event-row', ['o' => $o])@empty<li class="py-4 text-sm text-slate-500">Nothing listed.</li>@endforelse</ul>
    @endforeach
</div>
</x-site-layout>
