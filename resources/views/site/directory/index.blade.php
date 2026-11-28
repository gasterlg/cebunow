<x-site-layout :title="$category ? $category->label().' directory' : 'Verified directory'" description="English-speaking doctors, dentists, lawyers, coworking and more in Cebu — each listing checked by a human on a stated date.">
<x-site.crumbs :items="$category ? ['Directory' => route('directory.index'), $category->label() => null] : ['Directory' => null]" />
<div class="container-site py-6">
    <h1 class="mb-1 font-heading text-3xl font-bold text-sea-900">{{ $category ? $category->label() : 'Verified directory' }}</h1>
    <p class="mb-5 text-sm text-slate-600">Find an English-speaking dentist, lawyer, coworking space… Every listing shows when we last checked it.</p>
    <form method="get" class="mb-6 grid gap-3 rounded-lg bg-sea-50 p-4 sm:grid-cols-4">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search" aria-label="Search" class="s-input">
        <select name="area" class="s-input" aria-label="Area"><option value="">Any area</option>@foreach ($areas as $id => $n)<option value="{{ $id }}" @selected(($filters['area'] ?? '') == $id)>{{ $n }}</option>@endforeach</select>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="verified" value="1" @checked($filters['verified'] ?? false)> Verified only</label>
        <button class="s-btn">Search</button>
    </form>
    <nav class="mb-5 flex flex-wrap gap-2" aria-label="Categories">@foreach ($categories as $v => $l)<a href="{{ route('directory.category', $v) }}" @class(['s-chip hover:bg-sea-200', '!bg-sea-800 !text-white' => $category?->value === $v])>{{ $l }}</a>@endforeach</nav>
    @include('site.partials.grid', ['items' => $venues, 'empty' => 'No listings yet.'])
    <div class="mt-6">{{ $venues->links() }}</div>
</div>
</x-site-layout>
