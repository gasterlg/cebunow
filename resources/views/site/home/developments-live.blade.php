{{-- Block 8: New developments tracker (facts only) + Live here guides --}}
<section class="wrap hp-section hp-split" aria-label="New developments and living guides">
    <div class="hp-split__wide">
        <div class="section-head"><h2 class="h2" style="margin-bottom:4px">{{ $d['title'] }}</h2><a href="{{ route('developments.index') }}" class="more-link">See all →</a></div>
        <p class="fineprint">{{ $d['sub'] }}</p>
        <div class="table-box" tabindex="0" role="region" aria-label="Developments table, scrolls sideways on small screens">
            <table class="dev-table">
                <thead><tr><th scope="col">Project</th><th scope="col">Area</th><th scope="col">Status</th><th scope="col" class="num">Turnover</th></tr></thead>
                <tbody>
                    @forelse ($d['rows'] as $r)
                        <tr>
                            <td><a href="{{ $r['url'] ?? route('developments.index') }}"><b>{{ $r['name'] }}</b><br><small>{{ $r['developer'] }}</small></a></td>
                            <td>{{ $r['area'] }}</td>
                            <td>{{ $r['status'] }}</td>
                            <td class="num">{{ $r['year'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="hp-empty">No developments listed yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="hp-split__narrow">
        <h2 class="h2" style="margin-bottom:16px">{{ $d['guides_title'] }}</h2>
        <div class="guide-list">
            @foreach ($d['guides'] as $g)
                <a href="{{ $g['url'] }}"><span>{{ $g['title'] }}</span><span aria-hidden="true">→</span></a>
            @endforeach
        </div>
        <p class="guide-note">{{ $d['guides_note'] }}</p>
    </div>
</section>
