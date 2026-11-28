@props(['lists' => ['this-week'], 'headline' => null, 'sub' => null, 'dark' => false])
@php
    $labels = ['this-week' => 'This Week in Cebu (Thursday)', 'business-brief' => 'Cebu Business Brief (Monday)'];
    $id = 'nl-'.substr(md5(json_encode($lists).$headline), 0, 6);
@endphp
<form method="POST" action="{{ route('newsletter.subscribe') }}" {{ $attributes->class(['rounded-xl p-5', $dark ? 'bg-sea-800 text-white' : 'bg-mango-100 text-slate-900']) }}>
    @csrf
    @if ($headline)<p class="font-heading text-xl font-bold">{{ $headline }}</p>@endif
    @if ($sub)<p class="mt-1 text-sm {{ $dark ? 'text-sea-100' : 'text-slate-700' }}">{{ $sub }}</p>@endif

    @if (session('subscribed'))
        <p class="mt-3 rounded bg-white/90 p-3 text-sm font-medium text-emerald-800" role="status">Almost there — check your inbox and click the confirmation link.</p>
    @else
        <div class="mt-3 flex flex-col gap-2 sm:flex-row">
            <label for="{{ $id }}-email" class="sr-only">Email</label>
            <input id="{{ $id }}-email" type="email" name="email" required autocomplete="email" placeholder="you@example.com" class="s-input text-slate-900" value="{{ old('email') }}">
            <button class="s-btn whitespace-nowrap">Join</button>
        </div>
        @if (count($lists) === 1)
            <input type="hidden" name="lists[]" value="{{ $lists[0] }}">
        @else
            <fieldset class="mt-2 space-y-1 text-sm">
                @foreach ($lists as $l)
                    <label class="flex items-center gap-2"><input type="checkbox" name="lists[]" value="{{ $l }}" @checked(in_array($l, old('lists', [$lists[0]])))> {{ $labels[$l] }}</label>
                @endforeach
            </fieldset>
        @endif
        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
        <label class="mt-2 flex items-start gap-2 text-xs {{ $dark ? 'text-sea-100' : 'text-slate-700' }}">
            <input type="checkbox" name="consent" value="1" required class="mt-0.5" @checked(old('consent'))>
            <span>I agree to receive this free newsletter and to the <a href="{{ url('/privacy') }}" class="underline">privacy policy</a>. One-click unsubscribe in every email.</span>
        </label>
        @foreach (['email', 'lists', 'consent'] as $field)
            @error($field)<p class="mt-1 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>@enderror
        @endforeach
    @endif
</form>
