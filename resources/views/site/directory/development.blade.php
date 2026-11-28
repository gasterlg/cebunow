<x-site-layout :title="$dev->seo_title ?: $dev->name" :description="$dev->seo_description ?: \Illuminate\Support\Str::limit($dev->summary, 200)" :image="$dev->hero?->url()" :noindex="! $dev->isPublished()">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::development($dev)) !!}@endpush
<x-site.crumbs :items="['Live Here' => url('/live'), 'Developments' => route('developments.index'), $dev->name => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$dev" />
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">{{ $dev->name }}</h1>
    <p class="mb-4 text-slate-600">{{ collect([$dev->developer?->name, $dev->area?->name])->filter()->implode(' · ') }}</p>
    <dl class="mb-4 grid gap-3 rounded-lg bg-sea-50 p-4 text-sm sm:grid-cols-3">
        <div><dt class="font-semibold text-sea-800">Type</dt><dd>{{ $dev->type->label() }}</dd></div>
        <div><dt class="font-semibold text-sea-800">Stage</dt><dd>{{ $dev->dev_status->label() }}</dd></div>
        @if ($dev->turnover_year)<div><dt class="font-semibold text-sea-800">Turnover</dt><dd>{{ $dev->turnover_year }}</dd></div>@endif
        @if ($dev->price_min_php || $dev->price_max_php)<div class="sm:col-span-3"><dt class="font-semibold text-sea-800">Indicative price (as of {{ $dev->price_as_of?->format('j M Y') }})</dt>
            <dd>₱{{ number_format($dev->price_min_php) }}@if ($dev->price_max_php) – ₱{{ number_format($dev->price_max_php) }}@endif · <a class="underline" rel="noopener" href="{{ $dev->price_source_url }}">source</a></dd></div>@endif
    </dl>
    @if ($dev->summary)<p class="mb-4">{{ $dev->summary }}</p>@endif
    <x-site.disclaimer type="property" />
    @if ($dev->foreign_ownership_note)<p class="text-sm text-slate-600">{{ $dev->foreign_ownership_note }}</p>@endif
    @if ($dev->official_url)<p class="mt-4"><a class="s-btn-ghost" rel="noopener" href="{{ $dev->official_url }}">Official project page ↗</a></p>@endif
    <div class="mt-6"><x-site.meta-line :model="$dev" :byline="false" /></div>
</article>
</x-site-layout>
