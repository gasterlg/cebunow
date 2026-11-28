<?php

return [
    // 'log' until an email service provider is chosen. Add a driver by implementing App\Newsletter\Provider.
    'driver' => env('NEWSLETTER_DRIVER', 'log'),

    // Bump when the consent wording on the signup forms changes; stored with every consent.
    'consent_version' => '2026-11-v1',
];
