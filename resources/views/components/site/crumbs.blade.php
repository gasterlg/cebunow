@props(['items' => []])
{{-- $items: [label => url|null]. Emits visible breadcrumbs + BreadcrumbList JSON-LD. --}}
@php $all = array_merge(['Home' => route('home')], $items); @endphp
<nav aria-label="Breadcrumb" class="container-site pt-4 text-xs text-slate-500">
    <ol class="flex flex-wrap items-center gap-1">
        @foreach ($all as $label => $href)
            <li class="flex items-center gap-1">
                @if ($href && ! $loop->last)<a href="{{ $href }}" class="hover:underline">{{ $label }}</a><span aria-hidden="true">/</span>
                @else<span aria-current="page">{{ $label }}</span>@endif
            </li>
        @endforeach
    </ol>
</nav>
@push('jsonld')
    {!! \App\Support\JsonLd::script(\App\Support\JsonLd::breadcrumbs(collect($all)->map(fn ($u, $l) => [$l, $u])->values()->all())) !!}
@endpush
