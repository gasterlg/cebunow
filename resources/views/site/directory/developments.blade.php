<x-site-layout title="New developments in Metro Cebu" description="A sourced tracker of new condo and township projects in Metro Cebu: developer, area, status and turnover year. Facts only, no investment advice.">
<x-site.crumbs :items="['Live Here' => url('/live'), 'New developments' => null]" />
<div class="container-site py-6">
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">New developments tracker</h1>
    <x-site.disclaimer type="property" />
    @include('site.partials.grid', ['items' => $developments])
    <div class="mt-6">{{ $developments->links() }}</div>
</div>
</x-site-layout>
