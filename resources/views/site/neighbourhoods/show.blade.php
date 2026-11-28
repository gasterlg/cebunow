<x-site-layout :title="$area->name.': neighbourhood guide'" :description="$area->one_liner ?: \Illuminate\Support\Str::limit($area->intro, 200)" :image="$area->hero?->url()" :noindex="! $area->isPublished()">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::area($area)) !!}@endpush
<x-site.crumbs :items="['Neighbourhoods' => route('neighbourhoods.index'), $area->name => null]" />
<div class="container-site max-w-4xl py-6">
    <x-site.preview :model="$area" />
    <p class="text-xs font-semibold uppercase tracking-wide text-sea-600">{{ $area->city }}</p>
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">{{ $area->name }}</h1>
    @if ($area->one_liner)<p class="mb-2 text-lg text-slate-600">{{ $area->one_liner }}</p>@endif
    @if ($area->best_for)<p class="mb-3 flex flex-wrap gap-2">@foreach ($area->best_for as $b)<span class="s-chip">{{ $b }}</span>@endforeach</p>@endif
    <x-site.meta-line :model="$area" :byline="false" />
    @if ($area->hero)<x-site.img :media="$area->hero" :eager="true" sizes="(min-width: 896px) 896px, 100vw" class="my-5 w-full rounded-lg object-cover" /><p class="-mt-4 mb-4 text-xs text-slate-500">{{ $area->hero->credit }}</p>@endif
    @if ($area->intro)<p class="my-4 text-lg">{{ $area->intro }}</p>@endif
    <div class="prose-site">{!! \App\Support\Markdown::render($area->body) !!}</div>
    @if ($area->rent_notes)<aside class="my-6 rounded-lg bg-sea-50 p-4 text-sm"><b class="text-sea-800">Rent notes:</b> {{ $area->rent_notes }}</aside>@endif
    @if ($area->transport_notes)<aside class="my-6 rounded-lg bg-sea-50 p-4 text-sm"><b class="text-sea-800">Getting around:</b> {{ $area->transport_notes }}</aside>@endif
    @if ($events->isNotEmpty())<h2 class="s-h2 mt-8">Coming up here</h2>@include('site.partials.grid', ['items' => $events])@endif
    @if ($venues->isNotEmpty())<h2 class="s-h2 mt-8">Places in {{ $area->name }}</h2>@include('site.partials.grid', ['items' => $venues])@endif
    @if ($articles->isNotEmpty())<h2 class="s-h2 mt-8">Guides mentioning {{ $area->name }}</h2>@include('site.partials.grid', ['items' => $articles])@endif
</div>
</x-site-layout>
