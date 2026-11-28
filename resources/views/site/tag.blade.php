<x-site-layout :title="'#'.$tag->name" :description="'Everything tagged '.$tag->name.' in Cebu.'">
<x-site.crumbs :items="['#'.$tag->name => null]" />
<div class="container-site py-6"><h1 class="mb-6 font-heading text-3xl font-bold text-sea-900">#{{ $tag->name }}</h1>@include('site.partials.grid', ['items' => $items])</div>
</x-site-layout>
