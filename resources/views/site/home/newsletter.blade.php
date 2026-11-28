{{-- Block 3: newsletter strip. Double opt-in (see App\Newsletter\Subscriptions). No ads above this block. --}}
<section id="newsletter" class="hp-newsletter" aria-labelledby="nl-title">
    <div class="wrap">
        <div class="hp-newsletter__copy">
            <h2 id="nl-title">{{ $d['title'] }}</h2>
            <p>{{ $d['sub'] }}</p>
        </div>

        <form class="nl-form" method="POST" action="{{ route('newsletter.subscribe') }}">
            @csrf
            <input type="hidden" name="lists[]" value="this-week">
            <div class="visually-hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

            @if (session('subscribed'))
                <p class="nl-form__ok" role="status">Almost there — check your inbox and click the confirmation link.</p>
            @else
                <div class="nl-form__row">
                    <label for="nl-email" class="visually-hidden">Email address</label>
                    <input id="nl-email" type="email" name="email" required autocomplete="email" placeholder="you@email.com" value="{{ old('email') }}">
                    <button type="submit" class="btn btn--primary">Join the list</button>
                </div>
                <label class="nl-form__consent" for="nl-consent">
                    <input id="nl-consent" type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                    <span>I agree to receive this free newsletter. Double opt-in: we’ll email a confirmation link first.</span>
                </label>
                @foreach (['email', 'consent', 'lists'] as $field)
                    @error($field)<p class="nl-form__error" role="alert">{{ $message }}</p>@enderror
                @endforeach
                <div class="nl-form__note">
                    @if (config('site.whatsapp_channel_url'))Or follow on <a href="{{ config('site.whatsapp_channel_url') }}" rel="noopener">WhatsApp</a> · @endif
                    See our <a href="{{ url('/privacy') }}">privacy notice</a>
                </div>
            @endif
        </form>
    </div>
</section>
