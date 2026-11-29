@props(['title' => null, 'description' => null, 'image' => null, 'noindex' => false, 'canonical' => null, 'type' => 'website'])
{{-- Base layout for every public page: <head>/SEO, utility bar, header, <main>, footer, consent banner. --}}
@php
    $siteName = config('site.name');
    $fullTitle = $title ? $title.' · '.$siteName : $siteName.': '.config('site.tagline');
    $desc = $description ?: config('site.tagline');
    $canon = $canonical ?: url(request()->getPathInfo()); // built from APP_URL in non-local envs; query strings dropped
    $ogImage = $image ?: route('og.default', [], false);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($desc), 300) }}">
    <link rel="canonical" href="{{ $canon }}">
    @if ($noindex)<meta name="robots" content="noindex, follow">@endif
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title ?: $siteName }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($desc), 200) }}">
    <meta property="og:url" content="{{ $canon }}">
    <meta property="og:image" content="{{ url($ogImage) }}">
    @unless ($image)<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="{{ $siteName }}: {{ config('site.tagline') }}">@endunless
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ url($ogImage) }}">
    <meta name="theme-color" content="#0B2530">
    <link rel="icon" href="/cebunow_favicon.png" type="image/png">
    <script>document.documentElement.classList.add('js')</script>
    {{-- Fraunces (display) + Inter (body) from Bunny Fonts, a privacy-friendly mirror of Google Fonts. Swap the host to taste. --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=fraunces:500,600|inter:400,500,600,700&display=swap">
    {!! \App\Support\JsonLd::script(\App\Support\JsonLd::site()) !!}
    @stack('jsonld')
    @vite(['resources/css/site.css'])
    @if (filled(config('site.umami.website_id')) && app()->environment('production'))
        <script defer src="{{ config('site.umami.script_url') }}" data-website-id="{{ config('site.umami.website_id') }}" data-domains="cebunow.com,www.cebunow.com"></script>
    @endif
</head>
<body>
<a href="#main" class="skip-link">Skip to content</a>

@auth
    <div class="utility-bar" style="background:#000">
        <div class="wrap"><span>Staff view — unpublished content is visible to you only.</span><a href="{{ route('admin.dashboard') }}" style="text-decoration:underline">Open admin</a></div>
    </div>
@endauth

@include('partials.site.utility-bar')
@include('partials.site.header')

<main id="main">{{ $slot }}</main>

@include('partials.site.footer')
<x-site.consent />
</body>
</html>
