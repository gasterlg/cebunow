<x-site-layout :title="$venue->seo_title ?: $venue->name" :description="$venue->seo_description ?: \Illuminate\Support\Str::limit($venue->summary, 200)" :image="$venue->hero?->url()" :noindex="! $venue->isPublished()">
@push('jsonld'){!! \App\Support\JsonLd::script(\App\Support\JsonLd::venue($venue)) !!}@endpush
<x-site.crumbs :items="['Directory' => route('directory.index'), $venue->category->label() => route('directory.category', $venue->category->value), $venue->name => null]" />
<article class="container-site max-w-3xl py-6">
    <x-site.preview :model="$venue" /><x-site.sponsored :model="$venue" />
    <p class="text-xs font-semibold uppercase tracking-wide text-sea-600">{{ $venue->category->label() }}@if ($venue->area) · {{ $venue->area->name }}@endif</p>
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">{{ $venue->name }}</h1>
    <p class="mb-4 text-sm">@if ($venue->verified)<span class="s-chip !bg-emerald-100 !text-emerald-800">✓ Verified @if ($venue->last_checked_at) on {{ \App\Support\Manila::format($venue->last_checked_at, 'j M Y') }}@endif @if ($venue->check_method) · by {{ str_replace('-', ' ', $venue->check_method->value) }}@endif</span>@else<span class="s-chip">Not yet verified</span>@endif</p>
    @if ($venue->hero)<x-site.img :media="$venue->hero" :eager="true" sizes="(min-width: 768px) 768px, 100vw" class="mb-4 w-full rounded-lg object-cover" />@endif
    @if ($venue->summary)<p class="mb-4 text-lg">{{ $venue->summary }}</p>@endif
    <dl class="grid gap-3 rounded-lg bg-sea-50 p-4 text-sm sm:grid-cols-2">
        @if ($venue->address)<div><dt class="font-semibold text-sea-800">Address</dt><dd>{{ $venue->address }}</dd></div>@endif
        @if ($venue->phone)<div><dt class="font-semibold text-sea-800">Phone</dt><dd><a href="tel:{{ preg_replace('/[^+\d]/', '', $venue->phone) }}">{{ $venue->phone }}</a></dd></div>@endif
        @if ($venue->website)<div><dt class="font-semibold text-sea-800">Website</dt><dd><a class="text-sea-700 underline" rel="noopener" href="{{ $venue->website }}">{{ parse_url($venue->website, PHP_URL_HOST) }}</a></dd></div>@endif
        @if ($venue->booking_url)<div><dt class="font-semibold text-sea-800">Booking</dt><dd><a class="s-btn" rel="{{ $venue->has_affiliate_links || $venue->is_sponsored ? 'sponsored nofollow' : 'noopener' }}" href="{{ $venue->booking_url }}">Book</a></dd></div>@endif
        @if ($venue->price_level)<div><dt class="font-semibold text-sea-800">Price</dt><dd>{{ str_repeat('₱', $venue->price_level) }}</dd></div>@endif
        @if ($venue->languages)<div><dt class="font-semibold text-sea-800">Languages</dt><dd>{{ implode(', ', $venue->languages) }}</dd></div>@endif
        @if ($venue->accreditation)<div><dt class="font-semibold text-sea-800">Accreditation</dt><dd>{{ $venue->accreditation }}</dd></div>@endif
        @if ($venue->opening_hours)<div class="sm:col-span-2"><dt class="font-semibold text-sea-800">Hours</dt><dd>@foreach ($venue->opening_hours as $h)<div>{{ $h['days'] ?? '' }}: {{ $h['hours'] ?? '' }}</div>@endforeach</dd></div>@endif
    </dl>
    <div class="mt-6"><x-site.meta-line :model="$venue" :byline="false" /></div>
</article>
</x-site-layout>
