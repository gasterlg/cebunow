<x-site-layout title="Page not found" :noindex="true">
<div class="container-site max-w-xl py-20 text-center">
    <p class="font-heading text-6xl font-bold text-mango-600">404</p>
    <h1 class="mt-2 font-heading text-2xl font-bold text-sea-900">We couldn’t find that page</h1>
    <p class="mt-2 text-slate-600">It may have moved, or it isn’t published yet. Try search, or start from what’s on this week.</p>
    <form action="{{ route('search') }}" class="mx-auto mt-6 flex max-w-sm gap-2"><input type="search" name="q" class="s-input" aria-label="Search" placeholder="Search"><button class="s-btn">Search</button></form>
    <p class="mt-4"><a class="text-sea-700 underline" href="{{ route('home') }}">Go to the homepage</a></p>
</div>
</x-site-layout>
