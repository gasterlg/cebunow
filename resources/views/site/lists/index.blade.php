<x-site-layout title="Rankings & lists" description="Opinionated, transparent lists: the best of Cebu, with the criteria published. Placement is never for sale.">
<x-site.crumbs :items="['Lists' => null]" />
<div class="container-site py-6"><h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">Rankings &amp; lists</h1>
    <p class="mb-6 text-sm text-slate-600">Placement is never for sale. <a class="underline" href="{{ url('/how-we-rank') }}">How we rank</a>.</p>
    @include('site.partials.grid', ['items' => $lists])<div class="mt-6">{{ $lists->links() }}</div></div>
</x-site-layout>
