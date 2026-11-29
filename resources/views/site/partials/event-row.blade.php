{{-- $o: occurrence array from EventCalendar --}}
@php $e = $o['event']; @endphp
<li class="flex gap-3 py-2">
    <time datetime="{{ $e->isAllDay() ? $o['start']->toDateString() : $o['start']->toIso8601String() }}" class="w-16 shrink-0 text-sm font-semibold text-sea-800">{{ $e->isAllDay() ? '' : $o['start']->format('g:ia') }}</time>
    <div class="min-w-0">
        <a href="{{ $e->url() }}" class="font-medium text-slate-900 hover:underline">{{ $e->title }}</a>
        @if ($e->is_sponsored)<span class="s-partner ml-1">Partner</span>@endif
        <p class="truncate text-sm text-slate-600">{{ collect([$e->whereLabel(), $e->priceLabel(), \App\Support\EventCalendar::recurrenceLabel($e->recurrence)])->filter()->implode(' · ') }}</p>
    </div>
</li>
