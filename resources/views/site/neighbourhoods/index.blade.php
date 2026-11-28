<x-site-layout title="Neighbourhoods of Metro Cebu" description="Metro Cebu explained: IT Park, Cebu Business Park, Banilad, Lahug, Downtown, SRP, Mandaue, Mactan and more — who fits where.">
<x-site.crumbs :items="['Neighbourhoods' => null]" />
<div class="container-site py-6">
    <h1 class="mb-6 font-heading text-3xl font-bold text-sea-900">Neighbourhoods</h1>
    @forelse ($areas as $city => $list)
        <section class="mb-8"><h2 class="s-h2">{{ $city ?: 'Metro Cebu' }}</h2>@include('site.partials.grid', ['items' => $list])</section>
    @empty<p class="text-slate-500">Neighbourhood guides are coming soon.</p>@endforelse
</div>
</x-site-layout>
