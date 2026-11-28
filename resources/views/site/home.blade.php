<x-site-layout :description="config('site.tagline').' What’s on this week, where to go, how to live — and the people building Cebu.'">
    {{-- $h: homepage content from App\Support\Homepage\Builder (shape: Homepage\Sample). One partial per block. --}}
    @include('site.home.hero', ['d' => $h['hero']])                                  {{-- 2. This week in Cebu: 5 picks + Today & tomorrow --}}
    @include('site.home.newsletter', ['d' => $h['newsletter']])                      {{-- 3. Newsletter strip (no ads above this) --}}
    @include('site.home.weekend-new', ['d' => $h['weekend']])                        {{-- 4. This weekend + New & noteworthy --}}
    @if (config('site.ads.enabled'))<div class="wrap"><x-site.ad name="home-1" :after-block="6" /></div>@endif
    @include('site.home.builders', ['d' => $h['builders']])                          {{-- 5. Builders of Cebu --}}
    @include('site.home.first-week-neighbourhoods', ['d' => $h['first_week']])       {{-- 6. First week + Neighbourhoods --}}
    @include('site.home.eat-trips', ['d' => $h['eat_trips']])                        {{-- 7. Eat & Drink lists + Doable in a day? --}}
    @include('site.home.developments-live', ['d' => $h['developments']])             {{-- 8. New developments + Live here --}}
    @include('site.home.brief-directory', ['d' => $h['brief']])                      {{-- 9. Business Brief + Directory --}}
    @include('site.home.business-events', ['d' => $h['business_events']])            {{-- 10. Events for the business community --}}
</x-site-layout>
