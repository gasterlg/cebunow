<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex, nofollow">
        <title>{{ filled($title ?? null) ? $title.' · ' : '' }}{{ config('site.name') }} admin</title>
        <link rel="icon" href="/cebunow_favicon.png" type="image/png">
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=fraunces:500,600|inter:400,500,600,700&display=swap">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="margin:0;font-family:var(--font-body)">
        <div class="auth-page">
            <a href="{{ route('home') }}" class="auth-brand" aria-label="{{ config('site.name') }}, home">
                <svg width="40" height="40" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="10" fill="var(--sea)"/><circle cx="25" cy="11" r="4.5" fill="var(--mango)"/><path d="M6 24c3-3 5-3 8 0s5 3 8 0 5-3 8 0" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/></svg>
                <span class="auth-brand__name">{{ config('site.name') }}</span>
            </a>
            <main class="auth-card">
                {{ $slot }}
            </main>
            <p class="auth-foot">Staff area. <a href="{{ route('home') }}">← Back to the site</a></p>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
