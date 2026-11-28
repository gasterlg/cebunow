@php
    $user = auth()->user();
    $resources = \App\Admin\Resources\Registry::for($user);
    $groups = collect($resources)->groupBy(fn ($r) => $r::$group);
    $pendingSubmissions = \App\Admin\Resources\EventResource::allows($user)
        ? \App\Models\Event::where('source', 'submission')->whereIn('status', ['draft', 'in_review', 'changes_requested'])->count() : 0;
    $link = fn (string $route, string $pattern = null) => request()->routeIs($pattern ?? $route) ? 'adm-link is-active' : 'adm-link';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ ($title ?? 'Admin') }} · {{ config('site.name') }} admin</title>
    <link rel="icon" href="/cebunow_favicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=fraunces:500,600|inter:400,500,600,700&display=swap">
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body x-data="{ nav: false }" @keydown.escape.window="nav = false">
<a href="#content" class="visually-hidden" style="position:absolute;left:8px;top:8px;background:#fff;padding:8px;border-radius:8px">Skip to content</a>

<div x-show="nav" x-cloak class="adm-overlay" @click="nav = false" aria-hidden="true"></div>

<aside class="adm-sidebar" :class="{ 'is-open': nav }" aria-label="Admin navigation">
    <a href="{{ route('admin.dashboard') }}" wire:navigate class="adm-brand">
        <svg width="36" height="36" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="10" fill="var(--sea)"/><circle cx="25" cy="11" r="4.5" fill="var(--mango)"/><path d="M6 24c3-3 5-3 8 0s5 3 8 0 5-3 8 0" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/></svg>
        <div><div class="adm-brand__name">{{ config('site.name') }}</div><span class="adm-brand__tag">Admin</span></div>
    </a>

    <nav class="adm-nav">
        <div class="adm-nav__group" style="margin-top:4px">
            <div class="adm-nav__label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" wire:navigate class="{{ $link('admin.dashboard') }}"><x-admin.icon name="home" />Dashboard</a>
            @if ($user->canPublish())<a href="{{ route('admin.analytics') }}" wire:navigate class="{{ $link('admin.analytics') }}"><x-admin.icon name="chart" />Analytics</a>@endif
        </div>

        <div class="adm-nav__group">
            <div class="adm-nav__label">Workflow</div>
            <a href="{{ route('admin.verification') }}" wire:navigate class="{{ $link('admin.verification') }}"><x-admin.icon name="shield" />Verification &amp; stale</a>
            @if (\App\Admin\Resources\EventResource::allows($user))
                <a href="{{ route('admin.submissions') }}" wire:navigate class="{{ $link('admin.submissions') }}"><x-admin.icon name="inbox" />Event submissions @if ($pendingSubmissions)<span class="adm-count">{{ $pendingSubmissions }}</span>@endif</a>
            @endif
            <a href="{{ route('admin.media') }}" wire:navigate class="{{ $link('admin.media') }}"><x-admin.icon name="image" />Media library</a>
        </div>

        @foreach ($groups as $group => $items)
            <div class="adm-nav__group">
                <div class="adm-nav__label">{{ $group }}</div>
                @foreach ($items as $r)
                    <a href="{{ $r::url() }}" wire:navigate class="adm-link {{ request()->is('admin/r/'.$r::$slug.'*') ? 'is-active' : '' }}"><x-admin.icon :name="$r::$icon" />{{ \Illuminate\Support\Str::before($r::$plural, ' (') }}</a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="adm-user">
        <div class="adm-user__row">
            <span class="adm-avatar" aria-hidden="true">{{ $user->initials() }}</span>
            <div><div class="adm-user__name">{{ $user->name }}</div><div class="adm-user__role">{{ $user->role->label() }}</div></div>
        </div>
        <div class="adm-user__links">
            <a href="{{ route('profile.edit') }}">Account</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">View site ↗</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
        </div>
    </div>
</aside>

<div class="adm-main">
    <header class="adm-topbar">
        <button type="button" class="adm-menu-btn" @click="nav = true" aria-label="Open menu" :aria-expanded="nav.toString()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--ink)" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <span class="adm-topbar__title">{{ $title ?? 'Admin' }}</span>
    </header>

    <main id="content" class="adm-content">
        @if (session('status'))
            <div class="adm-alert adm-alert--ok" role="status">{{ session('status') }}</div>
        @endif
        {{ $slot }}
    </main>
</div>
</body>
</html>
