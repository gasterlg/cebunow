<x-site-layout :title="$title" :description="'Guides and lists: '.$title.' in Cebu.'">
<x-site.crumbs :items="[$title => null]" />
<div class="container-site py-6">
    <h1 class="mb-6 font-heading text-3xl font-bold text-sea-900">{{ $title }}</h1>
    @if ($hub === 'live')<p class="mb-6 flex flex-wrap gap-2"><a class="s-btn-ghost" href="{{ route('developments.index') }}">New developments tracker</a><a class="s-btn-ghost" href="{{ route('first-time') }}">First week checklist</a></p>@endif
    @if ($lists->isNotEmpty())<section class="mb-8"><h2 class="s-h2">Ranked lists</h2>@include('site.partials.grid', ['items' => $lists])</section>@endif
    <section>@if ($lists->isNotEmpty())<h2 class="s-h2">Articles</h2>@endif @include('site.partials.grid', ['items' => $articles])<div class="mt-6">{{ $articles->links() }}</div></section>
</div>
</x-site-layout>
