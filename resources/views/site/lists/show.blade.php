<x-site-layout :title="$list->seo_title ?: $list->title" :description="$list->seo_description ?: \Illuminate\Support\Str::limit($list->intro, 200)" :image="$list->hero?->url()" :noindex="! $list->isPublished()" type="article">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::ranking($list)) !!}@endpush
<x-site.crumbs :items="['Lists' => route('lists.index'), $list->title => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$list" />
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">{{ $list->title }}@if ($list->edition) <span class="text-slate-400">{{ $list->edition }}</span>@endif</h1>
    <x-site.meta-line :model="$list" />
    @if ($list->hero)<x-site.img :media="$list->hero" :eager="true" sizes="(min-width: 768px) 768px, 100vw" class="my-4 w-full rounded-lg object-cover" />@endif
    @if ($list->intro)<p class="my-4 text-lg">{{ $list->intro }}</p>@endif
    <details class="my-4 rounded-lg bg-sea-50 p-4 text-sm" open><summary class="cursor-pointer font-semibold text-sea-800">How we ranked this ({{ $list->method->label() }})</summary>
        <p class="mt-2 whitespace-pre-line">{{ $list->criteria }}</p>
        @if ($list->panel)<p class="mt-2"><b>Panel:</b> {{ collect($list->panel)->map(fn ($p) => ($p['name'] ?? '').(! empty($p['role']) ? ' ('.$p['role'].')' : ''))->implode(', ') }}</p>@endif
        <p class="mt-2 text-slate-600">Placement on this list is never sold. <a class="underline" href="{{ url('/how-we-rank') }}">Our ranking policy</a>.</p></details>
    <ol class="space-y-5">
        @foreach ($list->entries as $e)
            @php $name = $e->item?->name ?? $e->item?->title ?? $e->label; @endphp
            <li class="flex gap-4 rounded-lg border border-slate-200 p-4">
                <span class="font-heading text-3xl font-bold text-mango-600">{{ $e->rank }}</span>
                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-sea-900">@if ($e->item && method_exists($e->item, 'url'))<a class="hover:underline" href="{{ $e->item->url() }}">{{ $name }}</a>@else{{ $name }}@endif</h2>
                    @if ($e->photo)<x-site.img :media="$e->photo" sizes="(min-width: 768px) 600px, 90vw" class="my-2 max-h-56 rounded object-cover" />@endif
                    @if ($e->blurb)<p class="text-slate-700">{{ $e->blurb }}</p>@endif
                    @if ($e->tested_on)<p class="s-checked mt-1">Tested {{ $e->tested_on->format('j M Y') }}</p>@endif
                </div>
            </li>
        @endforeach
    </ol>
</article>
</x-site-layout>
