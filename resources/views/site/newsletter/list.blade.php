<x-site-layout :title="$list->label().' archive'" :description="'Past issues of '.$list->label().'.'">
<x-site.crumbs :items="['Newsletters' => route('newsletter.index'), $list->label() => null]" />
<div class="container-site max-w-2xl py-6"><h1 class="mb-4 font-heading text-3xl font-bold text-sea-900">{{ $list->label() }} — archive</h1>
    <ul class="divide-y divide-slate-100">@forelse ($issues as $i)<li class="py-3"><a class="font-medium text-sea-800 hover:underline" href="{{ $i->url() }}">#{{ $i->issue_number }} · {{ $i->subject }}</a><p class="text-xs text-slate-500">{{ \App\Support\Manila::format($i->published_at, 'j M Y') }}</p></li>@empty<li class="py-4 text-slate-500">The first issue is coming.</li>@endforelse</ul>
    <div class="mt-4">{{ $issues->links() }}</div>
    <div class="mt-8"><x-site.newsletter :lists="[$list->value]" headline="Get it in your inbox" /></div></div>
</x-site-layout>
