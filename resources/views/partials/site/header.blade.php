{{-- Block 1b: header — logo, 7-item menu, search, "Get the Thursday email" --}}
@php
    $nav = [
        'What’s On' => ['whats-on*', url('/whats-on')], 'Eat & Drink' => ['eat-drink*', url('/eat-drink')],
        'Neighbourhoods' => ['neighbourhoods*', url('/neighbourhoods')], 'Day Trips' => ['day-trips*', url('/day-trips')],
        'Live Here' => ['live*', url('/live')], 'People' => ['people*', url('/people')], 'Directory' => ['directory*', url('/directory')],
    ];
    $ctaHref = request()->routeIs('home') ? '#newsletter' : route('newsletter.index');
@endphp
<header class="site-header">
    <div class="wrap">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ config('site.name') }}, home">
            <svg width="36" height="36" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="10" fill="var(--sea)"/><circle cx="25" cy="11" r="4.5" fill="var(--mango)"/><path d="M6 24c3-3 5-3 8 0s5 3 8 0 5-3 8 0" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/></svg>
            <span class="brand__name">{{ config('site.name') }}</span>
        </a>

        <nav id="main-nav" class="main-nav" aria-label="Main">
            @foreach ($nav as $label => [$pattern, $href])
                <a href="{{ $href }}" @if (request()->is($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="header-actions">
            <a href="{{ route('search') }}" class="btn btn--icon" aria-label="Search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--ink)" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            </a>
            <a href="{{ $ctaHref }}" class="btn btn--primary"><span class="cta-long">Get the Thursday email</span><span class="cta-short">Newsletter</span></a>
            <button type="button" class="btn btn--icon nav-toggle" aria-label="Menu" aria-expanded="false" aria-controls="main-nav" data-nav-toggle>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--ink)" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
</header>
<script>
    (function () {
        var b = document.querySelector('[data-nav-toggle]'), n = document.getElementById('main-nav');
        if (!b || !n) return;
        b.addEventListener('click', function () {
            var open = n.classList.toggle('is-open');
            b.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    })();
</script>
