{{-- $set: PickSet with items.item loaded. 1 large + 4 small cards (week) or grid (weekend). --}}
@php $items = $set->items->filter(fn ($i) => $i->item); @endphp
@if ($items->isEmpty())
    <p class="text-slate-500">Picks are on the way.</p>
@elseif ($set->type->value === 'week')
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="lg:col-span-1 lg:row-span-2"><x-site.card :item="$items->first()->item" :why="$items->first()->why_go" :big="true" /></div>
        @foreach ($items->skip(1) as $i)
            <div><x-site.card :item="$i->item" :why="$i->why_go" /></div>
        @endforeach
    </div>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $i)<x-site.card :item="$i->item" :why="$i->why_go" />@endforeach
    </div>
@endif
@if ($set->editor_note)<p class="mt-3 text-sm italic text-slate-600">{{ $set->editor_note }}</p>@endif
<p class="mt-2 text-xs text-slate-500">Chosen by editors who live here @if ($set->last_checked_at) · ✓ checked {{ \App\Support\Manila::format($set->last_checked_at, 'j M Y') }}@endif</p>
