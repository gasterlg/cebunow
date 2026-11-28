<x-site-layout :title="$article->seo_title ?: $article->title" :description="$article->seo_description ?: $article->excerpt()" :image="$article->hero?->url()" :noindex="! $article->isPublished()" :canonical="$article->canonical_url ?: $article->url()" type="article">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::article($article)) !!}@endpush
<x-site.crumbs :items="[($article->section?->label() ?? 'Guides') => url('/'.($article->section?->urlPrefix() ?? 'live')), $article->title => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$article" /><x-site.sponsored :model="$article" />
    <p class="text-xs font-semibold uppercase tracking-wide text-sea-600">{{ $article->kind->label() }}@if ($article->section) · {{ $article->section->label() }}@endif</p>
    <h1 class="mb-2 font-heading text-3xl font-bold leading-tight text-sea-900 sm:text-4xl">{{ $article->title }}</h1>
    @if ($article->dek)<p class="mb-3 text-lg text-slate-600">{{ $article->dek }}</p>@endif
    <x-site.meta-line :model="$article" />
    @if ($article->hero)<figure class="my-5"><x-site.img :media="$article->hero" :eager="true" sizes="(min-width: 768px) 768px, 100vw" class="w-full rounded-lg object-cover" /><figcaption class="mt-1 text-xs text-slate-500">{{ $article->hero->credit }}</figcaption></figure>@endif
    @if ($article->verdict)
        <aside class="my-4 grid gap-3 rounded-lg bg-sea-50 p-4 text-sm sm:grid-cols-4">
            <div><b class="block text-sea-800">Doable in a day?</b>{{ $article->verdict->label() }}</div>
            @if ($article->travel_time)<div><b class="block text-sea-800">Travel</b>{{ $article->travel_time }}</div>@endif
            @if ($article->distance_km)<div><b class="block text-sea-800">Distance</b>{{ $article->distance_km }} km</div>@endif
            @if ($article->cost_per_person_php)<div><b class="block text-sea-800">Cost</b>₱{{ number_format($article->cost_per_person_php) }} / person</div>@endif
        </aside>
    @endif
    <x-site.disclaimer :type="$article->legal_disclaimer" />
    <div class="prose-site">{!! \App\Support\Markdown::render($article->body, $article->has_affiliate_links || $article->is_sponsored) !!}</div>
    <x-site.ad name="article-end" />
    @if ($article->tags->isNotEmpty())<p class="mt-8 flex flex-wrap gap-2">@foreach ($article->tags as $t)<a class="s-chip hover:bg-sea-200" href="{{ $t->url() }}">#{{ $t->name }}</a>@endforeach</p>@endif
    <div class="mt-8"><x-site.newsletter :lists="['this-week']" headline="Enjoyed this? Get the week’s best picks every Thursday." /></div>
</article>
@if ($related->isNotEmpty())<section class="container-site mt-6"><h2 class="s-h2">More in {{ $article->section?->label() }}</h2>@include('site.partials.grid', ['items' => $related])</section>@endif
</x-site-layout>
