@props(['name' => 'inline', 'afterBlock' => 99])
{{-- Ad slot. Off by default (site.ads.enabled). Hidden until consent. Never rendered above homepage block 4 (spec §16.3). --}}
@if (config('site.ads.enabled') && (int) $afterBlock >= 4)
    <aside data-ad-slot="{{ $name }}" hidden class="my-6 text-center" aria-label="Advertisement">
        <p class="mb-1 text-[10px] uppercase tracking-widest text-slate-400">Advertisement</p>
        <div class="mx-auto min-h-24 max-w-3xl rounded bg-slate-50"></div>
    </aside>
@endif
