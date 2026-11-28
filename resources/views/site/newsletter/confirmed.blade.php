<x-site-layout title="Subscription" :noindex="true">
<div class="container-site max-w-xl py-16 text-center">
    @if ($ok)<h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">You’re in 🎉</h1><p>You’re subscribed to <b>{{ $list->label() }}</b>. See you {{ $list->value === 'this-week' ? 'on Thursday' : 'on Monday' }}.</p>
    @else<h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">That link didn’t work</h1><p>It may have expired. <a class="underline" href="{{ route('newsletter.index') }}">Sign up again</a>.</p>@endif
    @if ($ok)<p class="mt-4">As a thank-you: <a class="underline" href="{{ route('first-time.print') }}">our printable first-week checklist</a>.</p>@endif
    <p class="mt-6"><a class="s-btn" href="{{ route('home') }}">Go to the homepage</a></p>
</div>
</x-site-layout>
