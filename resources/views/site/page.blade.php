<x-site-layout :title="$page->seo_title ?: $page->title" :description="$page->seo_description" :noindex="! $page->isPublished()">
<x-site.crumbs :items="[$page->title => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$page" />
    <h1 class="mb-4 font-heading text-3xl font-bold text-sea-900">{{ $page->title }}</h1>
    <x-site.disclaimer :type="$page->legal_disclaimer" />
    <div class="prose-site">{!! \App\Support\Markdown::render($page->body) !!}</div>
    @if ($corrections->isNotEmpty())
        <h2 class="s-h2 mt-8">Corrections log</h2>
        <ul class="space-y-3">@foreach ($corrections as $c)<li class="rounded-lg border border-slate-200 p-3 text-sm"><b>{{ $c->subject_label }}</b> · <span class="text-slate-500">{{ \App\Support\Manila::format($c->corrected_at, 'j M Y') }}</span><p class="mt-1">{{ $c->body }}</p></li>@endforeach</ul>
    @endif
</article>
</x-site-layout>
