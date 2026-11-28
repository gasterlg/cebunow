<x-site-layout title="Unsubscribe" :noindex="true">
<div class="container-site max-w-xl py-16 text-center">
    @if ($done)<h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">You’re unsubscribed</h1><p>You won’t get any more emails from us. Sorry to see you go.</p>
    @else<h1 class="mb-4 font-heading text-3xl font-bold text-sea-900">Unsubscribe?</h1>
        <form method="POST" action="{{ route('newsletter.unsubscribe.do', $token) }}">@csrf<button class="s-btn">Yes, unsubscribe me from everything</button></form>@endif
</div>
</x-site-layout>
