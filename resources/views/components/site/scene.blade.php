@props(['type' => 'hero'])
{{-- Placeholder illustration for photo slots (design sample art). Replace with <x-site.img> once real photos exist. --}}
@if ($type === 'portrait')
    <svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><circle cx="200" cy="190" r="70" fill="var(--sea-deep)"/><path d="M60 500c0-110 60-170 140-170s140 60 140 170z" fill="var(--sea-deep)"/></svg>
@else
    <svg viewBox="0 0 400 300" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><circle cx="300" cy="80" r="42" fill="var(--mango)"/><path d="M0 210c50-24 100-24 150 0s100 24 150 0 70-12 100-4v94H0z" fill="var(--sea-deep)"/><path d="M0 250c50-20 100-20 150 0s100 20 150 0 70-10 100-3v53H0z" fill="var(--sea-dark)"/></svg>
@endif
