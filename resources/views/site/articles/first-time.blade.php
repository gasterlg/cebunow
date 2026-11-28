<x-site-layout title="First time in Cebu: your first week" description="A step-by-step first-week checklist for visitors and newcomers to Cebu: airport, SIM, Grab, money, safety, renting, banking, healthcare.">
@foreach ($checklists as $c)@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::checklist($c)) !!}@endpush @endforeach
<x-site.crumbs :items="['First Time in Cebu' => null]" />
<div class="container-site py-6">
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">Start here: your first week in Cebu</h1>
    <p class="mb-2 text-slate-600">Pick your track. Each step links to a guide that was checked by someone who lives here.</p>
    <p class="mb-6"><a class="s-btn-ghost" href="{{ route('first-time.print') }}">🖨 Printable checklist (PDF)</a></p>
    <div class="grid gap-6 lg:grid-cols-2">
        @foreach ($tracks as $t)
            @php $c = $checklists[$t->value] ?? null; @endphp
            <section class="rounded-lg border border-slate-200 p-4">
                <h2 class="s-h2">{{ $c?->title ?? $t->label() }}</h2>
                @if ($c?->intro)<p class="mb-3 text-sm text-slate-600">{{ $c->intro }}</p>@endif
                <ol class="space-y-3">
                    @forelse ($c?->steps ?? [] as $s)
                        <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-mango-100 text-sm font-bold text-mango-700">{{ $s->step_no }}</span>
                            <div><p class="font-semibold">@if ($s->article)<a class="text-sea-800 hover:underline" href="{{ $s->article->url() }}">{{ $s->label }}</a>@else{{ $s->label }}@endif</p>@if ($s->summary)<p class="text-sm text-slate-600">{{ $s->summary }}</p>@endif</div></li>
                    @empty<li class="text-slate-500">Coming soon.</li>@endforelse
                </ol>
            </section>
        @endforeach
    </div>
    <section class="mt-10"><h2 class="s-h2">All first-time guides</h2>@include('site.partials.grid', ['items' => $articles])</section>
</div>
</x-site-layout>
