{{-- Block 5: Builders of Cebu — interview spotlight + recent profiles --}}
<section class="hp-builders" aria-label="Builders of Cebu">
    <div class="wrap">
        @if ($f = $d['feature'])
        <div class="hp-builders__feature">
            <div class="portrait">
                @if ($f['image'] ?? null)<x-site.img :media="$f['image']" sizes="(min-width: 1024px) 460px, 100vw" />@else<x-site.scene type="portrait" />@endif
                @if ($f['credit'])<span class="portrait__credit">{{ $f['credit'] }}</span>@endif
            </div>
            <div class="hp-builders__text">
                <div class="eyebrow">{{ $d['eyebrow'] }}</div>
                <blockquote>{{ $f['quote'] }}</blockquote>
                <div class="hp-builders__who">{{ $f['name'] }}@if ($f['role']) <span>· {{ $f['role'] }}</span>@endif</div>
                <a href="{{ $f['url'] }}" class="btn btn--dark">Read the interview →</a>
            </div>
        </div>
        @else
            <div class="eyebrow">{{ $d['eyebrow'] }}</div>
            <p class="hp-empty">The first interview is coming soon. <a href="{{ route('people.index') }}">Meet the people building Cebu</a>.</p>
        @endif
        <div class="builder-list">
            @foreach ($d['recent'] as $b)
                <a href="{{ $b['url'] ?? route('people.index') }}" class="card builder">
                    <div class="builder__avatar tone-{{ $b['tone'] }}">@if ($b['image'] ?? null)<x-site.img :media="$b['image']" sizes="64px" />@endif</div>
                    <div><div class="builder__name">{{ $b['name'] }}</div><div class="builder__role">{{ $b['role'] }}</div></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
