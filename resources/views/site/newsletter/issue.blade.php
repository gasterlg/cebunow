<x-site-layout :title="$issue->subject" :description="$issue->preheader" :noindex="! $issue->isPublished()" type="article">
@push('jsonld'){!! \App\Support\JsonLd::script(['@type' => 'Article', 'headline' => $issue->subject, 'datePublished' => $issue->published_at?->toIso8601String(), 'isPartOf' => ['@type' => 'CreativeWorkSeries', 'name' => $issue->list->label()], 'publisher' => ['@id' => url('/').'#org']]) !!}@endpush
<x-site.crumbs :items="['Newsletters' => route('newsletter.index'), $issue->list->label() => route('newsletter.list', $issue->list->value), '#'.$issue->issue_number => null]" />
<article class="container-site max-w-2xl py-6">
    <p class="text-xs font-semibold uppercase tracking-wide text-sea-600">{{ $issue->list->label() }} · #{{ $issue->issue_number }}</p>
    <h1 class="mb-4 font-heading text-3xl font-bold text-sea-900">{{ $issue->subject }}</h1>
    @foreach ($issue->sections ?? [] as $s)<section class="mb-6">@if (! empty($s['heading']))<h2 class="s-h2">{{ $s['heading'] }}</h2>@endif<div class="prose-site">{!! \App\Support\Markdown::render($s['body'] ?? '') !!}</div></section>@endforeach
    @if ($issue->partner)<p class="mt-6 rounded-lg bg-mango-100 p-3 text-sm"><span class="s-partner">Partner</span> {{ $issue->partner->name }}</p>@endif
    <div class="mt-8"><x-site.newsletter :lists="[$issue->list->value]" headline="Get the next one in your inbox" /></div>
</article>
</x-site-layout>
