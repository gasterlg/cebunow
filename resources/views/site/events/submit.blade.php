<x-site-layout title="Submit an event" description="Add your event to the Cebu calendar. Free. Every submission is checked by a person before it is published.">
<x-site.crumbs :items="['Events' => route('events.index'), 'Submit an event' => null]" />
<div class="container-site max-w-2xl py-6">
    <h1 class="mb-2 font-heading text-3xl font-bold text-sea-900">Submit an event</h1>
    <p class="mb-6 text-slate-600">Free to list. We check every event (usually within a few days) before it appears — we may contact you to confirm details. Submitting does not guarantee a listing, and listings can’t be bought.</p>

    @if (session('submitted'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-900" role="status"><b>Thank you!</b> Your event is in our review queue. We’ll email you only if we have a question.</div>
    @else
    <form method="POST" action="{{ route('events.submit.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="ts" value="{{ $ts }}">
        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

        @php
            $field = fn ($name, $label, $type = 'text', $req = false, $extra = '') => compact('name', 'label', 'type', 'req', 'extra');
        @endphp
        <div><label class="mb-1 block text-sm font-medium" for="title">Event name *</label><input id="title" name="title" value="{{ old('title') }}" required maxlength="150" class="s-input">@error('title')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium" for="category">Category *</label><select id="category" name="category" required class="s-input">@foreach ($categories as $v => $l)<option value="{{ $v }}" @selected(old('category') === $v)>{{ $l }}</option>@endforeach</select>@error('category')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="area_id">Area</label><select id="area_id" name="area_id" class="s-input"><option value="">—</option>@foreach ($areas as $id => $n)<option value="{{ $id }}" @selected(old('area_id') == $id)>{{ $n }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium" for="date">Date *</label><input id="date" type="date" name="date" value="{{ old('date') }}" required class="s-input">@error('date')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
            <div class="grid grid-cols-2 gap-2"><div><label class="mb-1 block text-sm font-medium" for="start_time">Starts *</label><input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}" required class="s-input"></div>
                <div><label class="mb-1 block text-sm font-medium" for="end_time">Ends</label><input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}" class="s-input"></div></div>
        </div>
        <div><label class="mb-1 block text-sm font-medium" for="venue_text">Venue and address *</label><input id="venue_text" name="venue_text" value="{{ old('venue_text') }}" required maxlength="200" class="s-input">@error('venue_text')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-3">
            <label class="flex items-end gap-2 pb-2 text-sm"><input type="checkbox" name="is_free" value="1" @checked(old('is_free'))> Free entry</label>
            <div><label class="mb-1 block text-sm font-medium" for="price_min_php">Price from (₱)</label><input id="price_min_php" type="number" min="0" name="price_min_php" value="{{ old('price_min_php') }}" class="s-input"></div>
            <div><label class="mb-1 block text-sm font-medium" for="ticket_url">Ticket / info link</label><input id="ticket_url" type="url" name="ticket_url" value="{{ old('ticket_url') }}" class="s-input">@error('ticket_url')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
        </div>
        <div><label class="mb-1 block text-sm font-medium" for="description">What is it? (max 2000 characters, plain text)</label><textarea id="description" name="description" rows="4" maxlength="2000" class="s-input">{{ old('description') }}</textarea></div>
        <div><label class="mb-1 block text-sm font-medium" for="organizer_text">Organiser</label><input id="organizer_text" name="organizer_text" value="{{ old('organizer_text') }}" maxlength="150" class="s-input"></div>
        <fieldset class="rounded-lg bg-sea-50 p-4">
            <legend class="px-1 text-sm font-semibold text-sea-800">Your contact (never shown publicly)</legend>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium" for="submitter_name">Your name *</label><input id="submitter_name" name="submitter_name" value="{{ old('submitter_name') }}" required class="s-input">@error('submitter_name')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                <div><label class="mb-1 block text-sm font-medium" for="submitter_email">Your email *</label><input id="submitter_email" type="email" name="submitter_email" value="{{ old('submitter_email') }}" required class="s-input">@error('submitter_email')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
            </div>
            <label class="mt-3 flex items-start gap-2 text-sm"><input type="checkbox" name="consent" value="1" required class="mt-1" @checked(old('consent'))><span>I’m allowed to share this event, and I agree you may email me about it. See the <a class="underline" href="{{ url('/privacy') }}">privacy policy</a>.</span></label>
            @error('consent')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
        </fieldset>
        <button class="s-btn">Submit for review</button>
    </form>
    @endif
</div>
</x-site-layout>
