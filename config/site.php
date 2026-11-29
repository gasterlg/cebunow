<?php

return [
    'name' => env('SITE_NAME', 'Cebu Now'),
    // The production domain; `php artisan site:check` warns if APP_URL doesn't use it.
    'domain' => env('SITE_DOMAIN', 'cebunow.com'),
    'tagline' => 'Cebu, explained by people who live here.',
    'entity' => env('SITE_ENTITY', '{ENTITY}'),
    'timezone' => 'Asia/Manila',
    'currency' => '₱',

    // Optional .ttf used for the generated social-share image (see App\Support\OgImage).
    'og_font' => env('SITE_OG_FONT'),

    // The weekly picks must be published by this time on this ISO weekday (4 = Thursday).
    'publish_day' => 4,
    'publish_time' => '07:00',

    'whatsapp_channel_url' => env('SITE_WHATSAPP_URL'),
    'linkedin_url' => env('SITE_LINKEDIN_URL'),

    // Social profiles shown in the utility bar and footer. Only the ones with a URL are rendered.
    'socials' => [
        'WhatsApp channel' => env('SITE_WHATSAPP_URL'),
        'Facebook' => env('SITE_FACEBOOK_URL'),
        'Instagram' => env('SITE_INSTAGRAM_URL'),
        'TikTok' => env('SITE_TIKTOK_URL'),
        'LinkedIn' => env('SITE_LINKEDIN_URL'),
        'YouTube' => env('SITE_YOUTUBE_URL'),
    ],

    // Analytics/ad scripts are only ever loaded AFTER the visitor accepts (see x-site.consent).
    // Own pageview counts (cookie-less, no IP) work regardless — see App\Http\Middleware\TrackPageView.
    'analytics' => [
        'script' => env('SITE_ANALYTICS_SCRIPT'),   // e.g. https://plausible.io/js/script.js
        'domain' => env('SITE_ANALYTICS_DOMAIN'),
    ],
    // First-party Umami (self-hosted, cookie-less). Loaded on public pages in production
    // only, and only when UMAMI_WEBSITE_ID is set. Unlike SITE_ANALYTICS_SCRIPT, this is not consent-gated.
    'umami' => [
        'website_id' => env('UMAMI_WEBSITE_ID'),
        'script_url' => env('UMAMI_SCRIPT_URL', 'https://stats.cebunow.com/script.js'),
    ],
    'ads' => [
        'enabled' => (bool) env('SITE_ADS_ENABLED', false), // master switch: off = no slots render at all
        'script' => env('SITE_ADS_SCRIPT'),
    ],

    'newsletter' => [
        'from' => [
            'address' => env('NEWSLETTER_FROM_ADDRESS', 'hello@news.cebunow.com'),
            'name' => env('NEWSLETTER_FROM_NAME', env('SITE_NAME', 'Cebu Now')),
        ],
        'reply_to' => [
            'address' => env('NEWSLETTER_REPLY_TO', 'admin@cebunow.com'),
            'name' => env('NEWSLETTER_REPLY_TO_NAME', env('SITE_NAME', 'Cebu Now')),
        ],
    ],

    'stale_days' => [
        'venue' => 90,
        'event' => 14,
        'development' => 90,
        'article' => 365,
    ],
];
