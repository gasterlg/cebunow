<x-site-layout title="Newsletters" description="This Week in Cebu (Thursday) and the Cebu Business Brief (Monday). Free, three minutes, one-click unsubscribe.">
<x-site.crumbs :items="['Newsletters' => null]" />
<div class="container-site max-w-2xl py-6">
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">Two free emails</h1>
    <ul class="mb-6 space-y-2 text-slate-700">
        <li><b>This Week in Cebu</b> — Thursday 7am. 5 picks, 3 openings, 1 interview, 1 practical tip. <a class="underline" href="{{ route('newsletter.list', 'this-week') }}">Archive</a></li>
        <li><b>Cebu Business Brief</b> — Monday. Openings, expansions, appointments, events and one number. <a class="underline" href="{{ route('newsletter.list', 'business-brief') }}">Archive</a></li>
    </ul>
    <x-site.newsletter :lists="['this-week', 'business-brief']" headline="Sign up" sub="We’ll email a confirmation link first (double opt-in)." />
</div>
</x-site-layout>
