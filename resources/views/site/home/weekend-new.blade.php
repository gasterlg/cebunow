{{-- Block 4: This weekend (+ recurring markets) and New & noteworthy --}}
<section class="wrap hp-section hp-split" aria-label="This weekend and new openings">
    <div class="hp-col" style="flex-basis:520px">
        <h2 class="h2" style="margin-bottom:4px">{{ $d['title'] }}</h2>
        <p class="lede">{{ $d['sub'] }}</p>
        @foreach ($d['items'] as $w)
            <a href="{{ $w['url'] }}" class="row-link weekend-row">
                <div class="weekend-row__day">{{ $w['day'] }}</div>
                <div class="weekend-row__main"><div class="weekend-row__title row-link__title">{{ $w['title'] }}</div><div class="weekend-row__meta">{{ $w['meta'] }}</div></div>
                <div class="weekend-row__price">{{ $w['price'] }}</div>
            </a>
        @endforeach
    </div>

    <div class="hp-col" style="flex-basis:360px">
        <h2 class="h2" style="margin-bottom:4px">{{ $d['new_title'] }}</h2>
        <p class="lede">{{ $d['new_sub'] }}</p>
        <div class="opening-list">
            @forelse ($d['openings'] as $o)
                <a href="{{ $o['url'] }}" class="card opening">
                    <div class="opening__thumb tone-{{ $o['tone'] }}">@if ($o['image'] ?? null)<x-site.img :media="$o['image']" sizes="88px" />@endif</div>
                    <div class="opening__body">
                        <div class="opening__name">{{ $o['name'] }}</div>
                        @if ($o['meta'])<div class="opening__meta">{{ $o['meta'] }}</div>@endif
                        @if ($o['checked'])<div class="checked">{{ $o['checked'] }}</div>@endif
                    </div>
                </a>
            @empty
                <p class="hp-empty">No new openings reviewed this month. <a href="{{ url('/eat-drink') }}">See Eat &amp; Drink</a>.</p>
            @endforelse
        </div>
    </div>
</section>
