<x-site-layout title="Search" :noindex="true">
<div class="container-site py-6">
    <h1 class="mb-4 font-heading text-3xl font-bold text-sea-900">Search</h1>
    <form method="get" class="mb-6 grid gap-3 sm:grid-cols-4"><input type="search" name="q" value="{{ $term }}" class="s-input sm:col-span-2" aria-label="Search" autofocus>
        <select name="type" class="s-input" aria-label="Type"><option value="">Everything</option>@foreach (['article' => 'Guides', 'event' => 'Events', 'venue' => 'Directory', 'area' => 'Neighbourhoods', 'interview' => 'People', 'list' => 'Lists'] as $v => $l)<option value="{{ $v }}" @selected($type === $v)>{{ $l }}</option>@endforeach</select>
        <button class="s-btn">Search</button></form>
    @if (mb_strlen($term) >= 2)<p class="mb-4 text-sm text-slate-500">{{ $results->count() }} result(s) for “{{ $term }}”</p>@include('site.partials.grid', ['items' => $results, 'empty' => 'No results. Try a different word.'])@endif
</div>
</x-site-layout>
