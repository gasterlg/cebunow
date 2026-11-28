<div>
    <h1 class="adm-h1">Verification queue &amp; stale content</h1>
    <p class="mb-4 text-sm text-slate-600">Live content, oldest check first. Re-check a listing (phone, visit or official site), then press <b>✓ Checked</b>. Anything older than the threshold counts as stale.</p>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        @foreach ($types as $key => $r)
            <button wire:click="$set('type', '{{ $key }}')" @class(['a-btn', 'a-btn-primary' => $type === $key])>
                {{ $r::$plural }} @if (($counts[$key] ?? 0) > 0)<span class="ml-1 rounded-full bg-red-600 px-1.5 text-xs text-white">{{ $counts[$key] }}</span>@endif
            </button>
        @endforeach
    </div>

    <div class="mb-4 flex flex-wrap items-center gap-4 text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" wire:model.live="staleOnly" class="rounded border-slate-300"> Stale only (&gt; {{ $days }} days or never)</label>
        @if ($type === 'venues')
            <label class="flex items-center gap-2">Checked by
                <select wire:model="method" class="a-input w-auto py-1">@foreach ($methods as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></label>
        @endif
    </div>

    <div class="a-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-3 py-2">Item</th><th class="px-3 py-2">Last checked</th><th class="px-3 py-2">Contact / source</th><th class="w-44"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rows as $row)
                    <tr wire:key="v-{{ $type }}-{{ $row->id }}">
                        <td class="px-3 py-2"><a class="font-medium text-sky-800 hover:underline" href="{{ $res::url('edit', $row->id) }}" wire:navigate>{{ $res::recordTitle($row) }}</a></td>
                        <td class="px-3 py-2 {{ $row->last_checked_at ?? null ? '' : 'font-semibold text-red-700' }}">{{ $this->ageLabel($row) }}</td>
                        <td class="px-3 py-2 text-slate-600">
                            @if ($row->phone ?? null){{ $row->phone }}@endif
                            @if ($row->website ?? $row->official_url ?? $row->source_url ?? null)<a class="ml-2 text-sky-700 underline" target="_blank" rel="noopener" href="{{ $row->website ?? $row->official_url ?? $row->source_url }}">site ↗</a>@endif
                        </td>
                        <td class="px-3 py-2 text-right"><button wire:click="markChecked({{ $row->id }})" class="a-btn a-btn-primary">✓ Checked</button></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-10 text-center text-slate-500">🎉 Nothing {{ $staleOnly ? 'stale' : 'live' }} here.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($rows->count() === 100)<p class="mt-2 text-xs text-slate-500">Showing the 100 oldest.</p>@endif
</div>
