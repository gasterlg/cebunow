{{-- Block 1a: utility bar --}}
@php($socials = array_filter(config('site.socials')))
<div class="utility-bar">
    <div class="wrap">
        <span>{{ \App\Support\Manila::weekLabel() }} · Updated every Thursday</span>
        @if ($socials)
            <ul aria-label="Follow us">
                @foreach ($socials as $label => $url)<li><a href="{{ $url }}" rel="noopener">{{ $label }}</a></li>@endforeach
            </ul>
        @endif
    </div>
</div>
