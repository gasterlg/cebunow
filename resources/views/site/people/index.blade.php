<x-site-layout title="Builders of Cebu: people & business" description="Interviews with the owners, developers, hoteliers, restaurateurs and founders who shape Cebu.">
<x-site.crumbs :items="['People' => null]" />
<div class="container-site py-6">
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">Builders of Cebu</h1>
    <p class="mb-4 text-slate-600">Interviews with the people shaping the city. <a class="text-sea-700 underline" href="{{ route('business-events') }}">Business events →</a></p>
    <nav class="mb-6 flex flex-wrap gap-2" aria-label="Series"><a href="{{ route('people.index') }}" @class(['s-chip', '!bg-sea-800 !text-white' => ! $series])>All</a>
        @foreach ($allSeries as $s)<a href="{{ route('people.index', ['series' => $s->value]) }}" @class(['s-chip', '!bg-sea-800 !text-white' => $series === $s])>{{ $s->label() }}</a>@endforeach</nav>
    @include('site.partials.grid', ['items' => $interviews, 'empty' => 'The first interviews are coming.'])<div class="mt-6">{{ $interviews->links() }}</div>
    <section class="mt-10 grid gap-6 lg:grid-cols-2"><x-site.newsletter :lists="['business-brief']" :dark="true" headline="Cebu Business Brief" sub="Monday mornings, for owners and managers." /></section>
</div>
</x-site-layout>
