{{-- Block 7: Eat & Drink ranked lists + "Doable in a day?" trip cards --}}
<section class="wrap hp-section hp-split" aria-label="Eat and drink lists, and day trips">
    <div class="hp-col">
        <div class="section-head"><h2 class="h2">{{ $d['lists_title'] }}</h2><a href="{{ route('lists.index') }}" class="more-link">All lists →</a></div>
        <div class="stack">
            @forelse ($d['lists'] as $l)
                <a href="{{ $l['url'] ?? route('lists.index') }}" class="card list-card">
                    <div class="list-card__thumb tone-{{ $l['tone'] }}">@if ($l['image'] ?? null)<x-site.img :media="$l['image']" sizes="72px" />@endif</div>
                    <div class="list-card__body">
                        <div class="list-card__title">{{ $l['title'] }}</div>
                        <div class="list-card__meta">{{ $l['meta'] }} · <u>How we rank</u></div>
                    </div>
                </a>
            @empty
                <p class="hp-empty">Our first ranked lists are being tested now.</p>
            @endforelse
        </div>
    </div>

    <div class="hp-col">
        <div class="section-head"><h2 class="h2">{{ $d['trips_title'] }}</h2><a href="{{ url('/day-trips') }}" class="more-link">All trips →</a></div>
        <div class="trip-grid">
            @forelse ($d['trips'] as $t)
                <a href="{{ $t['url'] ?? url('/day-trips') }}" class="card trip">
                    <div class="trip__name">{{ $t['name'] }}</div>
                    <div class="trip__meta">{{ collect([$t['time'], $t['cost']])->filter()->implode(' · ') }}</div>
                    @if ($t['verdict'] ?? null)<div class="verdict verdict--{{ $t['kind'] }}">{{ $t['verdict'] }}</div>@endif
                </a>
            @empty
                <p class="hp-empty">Day-trip verdicts are on the way.</p>
            @endforelse
        </div>
    </div>
</section>
