<x-site-layout :title="$interview->seo_title ?: $interview->title" :description="$interview->seo_description ?: $interview->pull_quote" :image="($interview->portrait ?? $interview->hero)?->url()" :noindex="! $interview->isPublished()" type="article" :canonical="$interview->url()">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::interview($interview)) !!}@endpush
<x-site.crumbs :items="['People' => route('people.index'), $interview->person->name => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$interview" /><x-site.sponsored :model="$interview" />
    <p class="text-xs font-semibold uppercase tracking-wide text-sea-600">{{ $interview->series->label() }}</p>
    <h1 class="mb-3 font-heading text-3xl font-bold leading-tight text-sea-900 sm:text-4xl">{{ $interview->title }}</h1>
    <div class="mb-5 flex items-center gap-4">
        @if ($interview->portrait)<x-site.img :media="$interview->portrait" :eager="true" sizes="112px" class="h-28 w-28 rounded-lg object-cover" /><span class="sr-only">{{ $interview->portrait->credit }}</span>@endif
        <div><p class="text-lg font-semibold">{{ $interview->person->name }}</p><p class="text-slate-600">{{ collect([$interview->person->role, $interview->organization?->name])->filter()->implode(', ') }}</p>
            @if ($interview->person->linkedin_url)<a class="text-sm text-sea-700 underline" rel="noopener" href="{{ $interview->person->linkedin_url }}">LinkedIn</a>@endif</div>
    </div>
    @if ($interview->pull_quote)<blockquote class="mb-6 border-l-4 border-mango-500 pl-4 font-heading text-xl italic text-slate-800">“{{ $interview->pull_quote }}”</blockquote>@endif
    @if ($interview->video_clip_url)<p class="mb-5"><a class="s-btn-ghost" rel="noopener" href="{{ $interview->video_clip_url }}">▶ Watch the 60-second clip</a></p>@endif
    <div class="prose-site">{!! \App\Support\Markdown::render($interview->body, $interview->is_sponsored) !!}</div>
    <div class="mt-6"><x-site.meta-line :model="$interview" />@if ($interview->approved_by_subject)<p class="s-checked">Facts reviewed by the interviewee.</p>@endif</div>
    <p class="mt-6 rounded-lg bg-slate-50 p-3 text-xs text-slate-500">Builders of Cebu is editorially independent and free to be featured in. We never tie coverage to buying anything. The publisher also runs a software company — see <a class="underline" href="{{ url('/about') }}">About</a>.</p>
</article>
@if ($more->isNotEmpty())<section class="container-site mt-6"><h2 class="s-h2">More Builders of Cebu</h2>@include('site.partials.grid', ['items' => $more])</section>@endif
</x-site-layout>
