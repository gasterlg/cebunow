@props(['type'])
@php
    $text = match ($type?->value ?? $type) {
        'visa' => 'Visa and immigration rules change and depend on your situation. This is general information, not legal advice — check with the Bureau of Immigration or a licensed Philippine lawyer before acting.',
        'property' => 'Property and ownership rules for foreigners are complex. This is general information, not legal or investment advice. Take advice from a licensed Philippine lawyer before you buy.',
        'health' => 'This is general information, not medical advice. Consult a licensed doctor for your situation.',
        default => null,
    };
@endphp
@if ($text)<aside class="my-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="note"><strong>Please note:</strong> {{ $text }}</aside>@endif
