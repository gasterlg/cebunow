<x-site-layout title="Business events in Cebu" description="Chamber events, conferences, launches and the Builders Breakfast — the business calendar for Cebu.">
<x-site.crumbs :items="['People' => route('people.index'), 'Business events' => null]" />
<div class="container-site py-6">
    <h1 class="mb-4 font-heading text-3xl font-bold text-sea-900">Business events</h1>
    @forelse ($days as $day => $list)
        <section class="mb-5"><h2 class="mb-1 text-sm font-bold uppercase tracking-wide text-sea-700">{{ \Carbon\CarbonImmutable::parse($day)->format('l j F') }}</h2>
            <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 px-3">@foreach ($list as $o)@include('site.partials.event-row', ['o' => $o])@endforeach</ul></section>
    @empty<p class="rounded-lg border border-dashed p-8 text-center text-slate-500">No business events listed yet.</p>@endforelse
    <p class="mt-6 text-sm"><a class="text-sea-700 underline" href="{{ route('events.submit') }}">Organising one? Submit it free →</a></p>
</div>
</x-site-layout>
