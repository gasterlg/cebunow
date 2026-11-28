@props(['item', 'why' => null, 'big' => false, 'compact' => false])
@php $c = \App\Support\Card::from($item, $why); @endphp
<article {{ $attributes->class(['group flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white', 'h-full' => true]) }}>
    @if ($c['image'] && ! $compact)
        <a href="{{ $c['url'] }}" tabindex="-1" aria-hidden="true">
            <x-site.img :media="$c['image']" :eager="$big" sizes="(min-width: 1024px) 400px, 100vw" class="w-full object-cover {{ $big ? 'aspect-[16/10]' : 'aspect-[16/9]' }}" />
        </a>
    @endif
    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <p class="mb-1 flex flex-wrap items-center gap-2 text-xs font-medium uppercase tracking-wide text-sea-600">
            @if ($c['partner'])<span class="s-partner">Partner</span>@endif
            <span>{{ $c['kicker'] }}</span>
        </p>
        <h3 class="{{ $big ? 'text-xl sm:text-2xl' : 'text-base' }} font-bold leading-snug text-sea-900">
            <a href="{{ $c['url'] }}" class="hover:underline">{{ $c['title'] }}</a>
        </h3>
        @if ($c['meta'])<p class="mt-1 text-sm text-slate-600">{{ $c['meta'] }}</p>@endif
        @if ($c['blurb'] && ! $compact)<p class="mt-2 text-sm text-slate-700">{{ $c['blurb'] }}</p>@endif
        @if ($c['checked'])<p class="s-checked mt-auto pt-2">✓ Checked on {{ \App\Support\Manila::format($c['checked'], 'j M Y') }}</p>@endif
    </div>
</article>
