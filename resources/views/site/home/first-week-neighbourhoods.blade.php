{{-- Block 6: Start here — your first week (tabs) + Neighbourhoods grid --}}
<section class="wrap hp-section hp-split" aria-label="First week and neighbourhoods">
    <div class="hp-col" data-tabs>
        <h2 class="h2" style="margin-bottom:4px">{{ $d['title'] }}</h2>
        <p class="lede" style="margin-bottom:18px">{{ $d['sub'] }}</p>

        {{-- Tabs only appear with JS when both tracks have steps; without JS, tracks are listed one after the other. --}}
        @if (count($d['tracks']) > 1)
            <div class="tabs" role="tablist" aria-label="Track">
                @foreach ($d['tracks'] as $key => $track)
                    <button type="button" class="tab" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-tab="{{ $key }}">{{ $track['label'] }}</button>
                @endforeach
            </div>
        @endif

        @foreach ($d['tracks'] as $key => $track)
            <div class="track" id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" data-panel="{{ $key }}">
                <h3 class="panel-title">{{ $track['label'] }}</h3>
                <ol class="steps">
                    @foreach ($track['steps'] as $i => $step)
                        <li><a href="{{ $step['url'] ?? $d['url'] }}" class="step">
                            <span class="step__n">{{ $i + 1 }}</span>
                            <span class="step__label">{{ $step['label'] }}</span>
                            <span class="step__note">{{ $step['note'] }}</span>
                        </a></li>
                    @endforeach
                </ol>
            </div>
        @endforeach
    </div>

    <div class="hp-col">
        <h2 class="h2" style="margin-bottom:4px">{{ $d['areas_title'] }}</h2>
        <p class="lede">{{ $d['areas_sub'] }}</p>
        <div class="hood-grid">
            @foreach ($d['areas'] as $a)
                <a href="{{ $a['url'] ?? route('neighbourhoods.index') }}" class="card hood">
                    <div class="hood__bar hood__bar--{{ $a['bar'] }}"></div>
                    <div class="hood__name">{{ $a['name'] }}</div>
                    @if ($a['best'])<div class="hood__best">Best for {{ $a['best'] }}</div>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>
<script>
    (function () {
        var root = document.querySelector('[data-tabs]');
        if (!root) return;
        var tabs = [].slice.call(root.querySelectorAll('[data-tab]')), panels = [].slice.call(root.querySelectorAll('[data-panel]'));
        if (!tabs.length) return;
        function show(key, focus) {
            tabs.forEach(function (t) { var on = t.dataset.tab === key; t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1; if (on && focus) t.focus(); });
            panels.forEach(function (p) { p.hidden = p.dataset.panel !== key; });
        }
        tabs.forEach(function (t, i) {
            t.addEventListener('click', function () { show(t.dataset.tab); });
            t.addEventListener('keydown', function (e) {
                var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
                if (n !== null) { e.preventDefault(); show(tabs[(n + tabs.length) % tabs.length].dataset.tab, true); }
            });
        });
        show(tabs[0].dataset.tab);
    })();
</script>
