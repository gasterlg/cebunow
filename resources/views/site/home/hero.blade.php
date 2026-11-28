{{-- Block 2: hero — "This week in Cebu", 5 picks (1 large, 4 small) + Today & tomorrow --}}
<section class="wrap hp-hero" aria-labelledby="hero-title">
    <div class="hp-hero__head">
        <div>
            <div class="eyebrow">{{ $d['eyebrow'] }}</div>
            <h1 class="h1" id="hero-title">{{ $d['title'][0] }}<br>{{ $d['title'][1] }}</h1>
        </div>
        <p>{{ $d['intro'] }}</p>
    </div>

    <div class="hp-hero__body">
        <div class="hp-hero__main">
            @if ($f = $d['feature'])
            <a href="{{ $f['url'] }}" class="card pick-feature">
                <div class="pick-feature__art">
                    @if ($f['image'] ?? null)<x-site.img :media="$f['image']" eager sizes="(min-width: 1024px) 560px, 100vw" />@else<x-site.scene type="hero" />@endif
                    <span class="pick-feature__badge">{{ $f['badge'] }}</span>
                    @if ($f['credit'])<span class="pick-feature__credit">{{ $f['credit'] }}</span>@endif
                </div>
                <div class="pick-feature__body">
                    <div class="pick-feature__meta">{{ $f['meta'] }}</div>
                    <h2 class="pick-feature__title">{{ $f['title'] }}</h2>
                    <p class="pick-feature__blurb">{{ $f['blurb'] }}</p>
                    @if ($f['checked'])<div class="checked"><x-site.tick />{{ $f['checked'] }}</div>@endif
                </div>
            </a>
            @else
                <p class="hp-empty">This week’s picks are on their way. Meanwhile, <a href="{{ route('events.index') }}">browse the full calendar</a>.</p>
            @endif

            <div class="pick-grid">
                @foreach ($d['picks'] as $p)
                    <a href="{{ $p['url'] ?? url('/whats-on/this-week') }}" class="card pick-small">
                        <div class="pick-small__thumb tone-{{ $p['tone'] }}">@if ($p['image'] ?? null)<x-site.img :media="$p['image']" sizes="96px" />@endif</div>
                        <div class="pick-small__body">
                            <div class="pick-small__cat">{{ $p['cat'] }}</div>
                            <div class="pick-small__title">{{ $p['title'] }}</div>
                            <div class="pick-small__meta">{{ $p['meta'] }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <aside class="today" aria-labelledby="today-title">
            <div class="today__head">
                <h2 id="today-title">Today &amp; tomorrow</h2>
                <a href="{{ route('events.index') }}" class="more-link">Full calendar →</a>
            </div>
            @forelse ($d['today'] as $t)
                <a href="{{ $t['url'] ?? route('whatson.today') }}" class="row-link today__row">
                    <div class="today__when">{{ $t['when'] }}</div>
                    <div><div class="today__title row-link__title">{{ $t['title'] }}</div><div class="today__venue">{{ $t['venue'] }}</div></div>
                </a>
            @empty
                <p class="hp-empty">Nothing listed for today or tomorrow yet.</p>
            @endforelse
        </aside>
    </div>
</section>
