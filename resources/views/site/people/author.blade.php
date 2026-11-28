<x-site-layout :title="$person->name" :description="\Illuminate\Support\Str::limit($person->bio, 200)" type="profile">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::profile($person)) !!}@endpush
<x-site.crumbs :items="[$person->name => null]" />
<div class="container-site py-6">
    <div class="mb-6 flex items-center gap-4">@if ($person->photo)<x-site.img :media="$person->photo" sizes="96px" class="h-24 w-24 rounded-full object-cover" />@endif
        <div><h1 class="font-heading text-3xl font-bold text-sea-900">{{ $person->name }}</h1><p class="text-slate-600">{{ $person->role }}</p></div></div>
    @if ($person->bio)<p class="mb-6 max-w-2xl">{{ $person->bio }}</p>@endif
    <h2 class="s-h2">Articles &amp; interviews</h2>@include('site.partials.grid', ['items' => $articles->concat($interviews)])
</div>
</x-site-layout>
