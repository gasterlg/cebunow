{{-- Block 9: Cebu Business Brief signup + Directory search --}}
<section class="wrap hp-section hp-pair" aria-label="Business brief and directory">
    <div class="panel panel--dark">
        <div class="eyebrow eyebrow--light">{{ $d['eyebrow'] }}</div>
        <h2>{{ $d['title'] }}</h2>
        <ul class="brief-list">
            @foreach ($d['items'] as $item)<li>{{ $item }}</li>@endforeach
        </ul>
        <div class="btn-row">
            <a href="{{ route('newsletter.list', 'business-brief') }}" class="btn btn--primary">Subscribe</a>
            @if (config('site.linkedin_url'))<a href="{{ config('site.linkedin_url') }}" class="btn btn--outline-dark" rel="noopener">Follow on LinkedIn</a>@endif
        </div>
    </div>

    @if (count($d['dir_categories']))
    <div class="panel panel--light">
        <h2>{{ $d['dir_title'] }}</h2>
        <p>{{ $d['dir_sub'] }}</p>
        <form action="{{ route('directory.index') }}" method="get" role="search">
            <label for="dir-q" class="visually-hidden">Search the directory</label>
            <input id="dir-q" class="search-input" type="search" name="q" placeholder="Find an English-speaking dentist…">
        </form>
        <div class="chip-row">
            @foreach ($d['dir_categories'] as $slug => $label)<a href="{{ route('directory.category', $slug) }}" class="chip">{{ $label }}</a>@endforeach
        </div>
        <div class="checked"><x-site.tick />Verified badge with the date last checked</div>
    </div>
    @endif
</section>
