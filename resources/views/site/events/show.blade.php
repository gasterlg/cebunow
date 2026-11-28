<x-site-layout :title="$event->seo_title ?: $event->title" :description="$event->seo_description ?: $event->why_go ?: \Illuminate\Support\Str::limit($event->description, 200)" :image="$event->hero?->url()" :noindex="! $event->isPublished()" :canonical="$event->url()">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::event($event)) !!}@endpush
<x-site.crumbs :items="['What’s On' => route('whatson.hub'), 'Events' => route('events.index'), $event->title => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$event" /><x-site.sponsored :model="$event" />
    <p class="text-xs font-semibold uppercase tracking-wide text-sea-600">{{ $event->category->label() }}@if ($event->area) · {{ $event->area->name }}@endif</p>
    <h1 class="mb-3 font-heading text-3xl font-bold text-sea-900">{{ $event->title }}</h1>
    @if ($event->hero)<x-site.img :media="$event->hero" :eager="true" sizes="(min-width: 768px) 768px, 100vw" class="mb-1 w-full rounded-lg object-cover" /><p class="mb-4 text-xs text-slate-500">{{ $event->hero->credit }}</p>@endif
    <dl class="mb-6 grid gap-3 rounded-lg bg-sea-50 p-4 text-sm sm:grid-cols-2">
        <div><dt class="font-semibold text-sea-800">When</dt><dd>{{ \App\Support\Manila::format($event->start_at, 'l j F Y, g:ia') }}@if ($event->end_at) – {{ \App\Support\Manila::format($event->end_at, 'g:ia') }}@endif
            @if ($event->recurrence)<br><span class="text-slate-600">{{ \App\Support\EventCalendar::recurrenceLabel($event->recurrence) }}</span>@endif</dd></div>
        <div><dt class="font-semibold text-sea-800">Where</dt><dd>@if ($event->venue)<a class="text-sea-700 hover:underline" href="{{ $event->venue->url() }}">{{ $event->venue->name }}</a>@else{{ $event->venue_text }}@endif</dd></div>
        <div><dt class="font-semibold text-sea-800">Price</dt><dd>{{ $event->priceLabel() ?: 'See organiser' }}</dd></div>
        @if ($event->ticket_url)<div><dt class="font-semibold text-sea-800">Tickets</dt><dd><a class="s-btn" rel="{{ $event->source === \App\Enums\EventSource::Submission ? 'ugc nofollow noopener' : ($event->has_affiliate_links || $event->is_sponsored ? 'sponsored nofollow' : 'noopener') }}" href="{{ $event->ticket_url }}">Get tickets</a></dd></div>@endif
    </dl>
    @if ($event->description)<div class="prose-site">{!! nl2br(e($event->description)) !!}</div>@endif
    <div class="mt-6"><x-site.meta-line :model="$event" /></div>
</article>
</x-site-layout>
