{{-- Block 10: Events for the business community --}}
<section class="wrap hp-section" aria-labelledby="biz-title">
    <div class="section-head"><h2 class="h2" id="biz-title">{{ $d['title'] }}</h2><a href="{{ route('business-events') }}" class="more-link">All business events →</a></div>
    <div class="event-grid">
        @forelse ($d['items'] as $e)
            <a href="{{ $e['url'] ?? route('business-events') }}" class="card biz-event">
                <div class="biz-event__date"><div class="biz-event__mon">{{ $e['mon'] }}</div><div class="biz-event__day">{{ $e['day'] }}</div></div>
                <div><div class="biz-event__title">{{ $e['title'] }}</div><div class="biz-event__meta">{{ $e['meta'] }}</div></div>
            </a>
        @empty
            <p class="hp-empty">No business events in the next few weeks. <a href="{{ route('events.submit') }}">Organising one? Tell us</a>.</p>
        @endforelse
    </div>
</section>
