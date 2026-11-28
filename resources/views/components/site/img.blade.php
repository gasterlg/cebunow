@props(['media', 'sizes' => '(min-width: 1024px) 380px, 100vw', 'eager' => false])
{{-- Responsive image: WebP srcset when variants exist; always width/height to prevent layout shift. --}}
<img src="{{ $media->urlFor(800) }}"
     @if ($media->srcset()) srcset="{{ $media->srcset() }}" sizes="{{ $sizes }}" @endif
     alt="{{ $media->alt }}"
     @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
     loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" @if ($eager) fetchpriority="high" @endif
     {{ $attributes }}>
