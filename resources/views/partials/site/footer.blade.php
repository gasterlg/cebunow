{{-- Block 11: footer — trust pages, socials, "An independent publication by {entity}" --}}
@php
    $socials = array_filter(config('site.socials'));
    $partnerPage = \App\Models\Page::visible()->where('slug', 'partner-with-us')->exists(); // only once the legal structure is decided (plan §13)
@endphp
<footer class="site-footer">
    <div class="wrap">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="footer-brand__name">{{ config('site.name') }}</div>
                <p>{{ config('site.tagline') }} The independent English guide to what’s on, how to live, and who is building the city.</p>
            </div>
            <div class="footer-cols">
                <div class="footer-col">
                    <b>Trust</b>
                    <a href="{{ url('/about') }}">About</a>
                    <a href="{{ url('/editorial-standards') }}">Editorial standards</a>
                    <a href="{{ url('/how-we-rank') }}">How we rank</a>
                    <a href="{{ url('/sponsored-content-policy') }}">Sponsored-content policy</a>
                    <a href="{{ url('/corrections') }}">Corrections</a>
                </div>
                <div class="footer-col">
                    <b>Get involved</b>
                    <a href="{{ route('events.submit') }}">Submit an event</a>
                    <a href="{{ url('/contact') }}">Contact</a>
                    @if ($partnerPage)<a href="{{ url('/partner-with-us') }}">Partner with us</a>@endif
                    <a href="{{ url('/privacy') }}">Privacy</a>
                    @if (config('site.analytics.script') || config('site.ads.enabled'))<a href="#" onclick="window.reopenConsent && window.reopenConsent(); return false;">Cookie settings</a>@endif
                </div>
                @if ($socials)
                    <div class="footer-col">
                        <b>Follow</b>
                        @foreach ($socials as $label => $url)<a href="{{ $url }}" rel="noopener">{{ $label }}</a>@endforeach
                    </div>
                @endif
            </div>
        </div>
        <div class="footer-legal">An independent publication by {{ config('site.entity') }}. Sponsored items are always labelled “Partner”.</div>
    </div>
</footer>
