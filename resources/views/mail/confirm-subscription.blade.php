<x-mail::message>
# One click to confirm

Thanks for signing up to {{ config('site.name') }}. Please confirm so we know this address is yours:

@foreach ($links as $label => $url)
<x-mail::button :url="$url">Confirm “{{ $label }}”</x-mail::button>
@endforeach

If you didn't ask for this, ignore this email — nothing will be sent. The links expire in 3 days.
</x-mail::message>
