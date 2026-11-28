{{-- Renders one Field. Expects $f (App\Admin\Field), $path (wire:model path), $disabled --}}
@php
    $id = 'f-'.str_replace(['.', '*'], '-', $path);
    $dis = $disabled ?? false;
@endphp
<div>
    @if ($f->type === 'toggle')
        <label class="flex items-start gap-2 text-sm text-slate-700">
            <input type="checkbox" wire:model="{{ $path }}" @disabled($dis) class="mt-0.5 rounded border-slate-300 text-sky-700 focus:ring-sky-300">
            <span>{{ $f->label }}</span>
        </label>
    @else
        <label for="{{ $id }}" class="a-label">{{ $f->label }} @if ($f->required)<span class="text-red-500">*</span>@endif</label>
    @endif

    @switch($f->type)
        @case('text')
        @case('slug')
            <input id="{{ $id }}" type="text" wire:model="{{ $path }}" @disabled($dis) placeholder="{{ $f->placeholder }}" class="a-input" @if($f->max) maxlength="{{ $f->max }}" @endif>
            @break
        @case('password')
            <input id="{{ $id }}" type="password" wire:model="{{ $path }}" autocomplete="new-password" @disabled($dis) class="a-input">
            @break
        @case('url')
            <input id="{{ $id }}" type="url" wire:model="{{ $path }}" @disabled($dis) placeholder="https://" class="a-input">
            @break
        @case('number')
            <input id="{{ $id }}" type="number" step="any" wire:model="{{ $path }}" @disabled($dis) class="a-input">
            @break
        @case('date')
            <input id="{{ $id }}" type="date" wire:model="{{ $path }}" @disabled($dis) class="a-input">
            @break
        @case('datetime')
            <input id="{{ $id }}" type="datetime-local" wire:model="{{ $path }}" @disabled($dis) class="a-input">
            @break
        @case('textarea')
            <textarea id="{{ $id }}" rows="{{ $f->rowsHeight }}" wire:model="{{ $path }}" @disabled($dis) class="a-input"></textarea>
            @break
        @case('markdown')
            <div x-data="{ pick: '' }">
                <textarea x-ref="ta" id="{{ $id }}" rows="{{ $f->rowsHeight }}" wire:model="{{ $path }}" @disabled($dis) class="a-input font-mono text-[13px] leading-relaxed" spellcheck="true"></textarea>
                @unless ($dis)
                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span>Insert image:</span>
                    <select x-model="pick" class="a-input w-auto py-1 text-xs" aria-label="Image from media library">
                        <option value="">choose from library…</option>
                        @foreach (\App\Models\Media::latest('id')->limit(60)->get() as $mm)<option value="{{ $mm->id }}">#{{ $mm->id }} · {{ $mm->alt ?: basename($mm->path) }}</option>@endforeach
                    </select>
                    <button type="button" class="a-btn px-2 py-1 text-xs"
                        @click="if (pick) { const t = $refs.ta, s = '\n\n![](media:' + pick + ')\n\n', i = t.selectionStart ?? t.value.length; t.setRangeText(s, i, i, 'end'); t.dispatchEvent(new Event('input', { bubbles: true })); pick = ''; }">Insert</button>
                    <span>Markdown: <code>**bold**</code>, <code>## heading</code>, <code>[text](url)</code></span>
                </div>
                @endunless
            </div>
            @break
        @case('tags')
            <input id="{{ $id }}" type="text" wire:model="{{ $path }}" @disabled($dis) class="a-input" placeholder="lechon, coffee, brunch">
            @break
        @case('select')
            <select id="{{ $id }}" wire:model="{{ $path }}" @disabled($dis) class="a-input">
                <option value="">—</option>
                @foreach ($f->optionMap() as $v => $l)
                    <option value="{{ $v }}">{{ $l }}</option>
                @endforeach
            </select>
            @break
        @case('belongsTo')
            <select id="{{ $id }}" wire:model="{{ $path }}" @disabled($dis) class="a-input">
                <option value="">—</option>
                @foreach ($f->recordOptions() as $v => $l)
                    <option value="{{ $v }}">{{ $l }}</option>
                @endforeach
            </select>
            @break
        @case('media')
            @php($mediaOptions = $f->recordOptions())
            <select id="{{ $id }}" wire:model.live="{{ $path }}" @disabled($dis) class="a-input">
                <option value="">— none —</option>
                @foreach ($mediaOptions as $v => $l)
                    <option value="{{ $v }}">{{ $l }}</option>
                @endforeach
            </select>
            @php($picked = data_get($this, $path))
            @if ($picked && ($m = \App\Models\Media::find($picked)))
                <img src="{{ $m->url() }}" alt="{{ $m->alt }}" class="mt-2 h-20 rounded border border-slate-200 object-cover">
                @if (blank($m->credit) || blank($m->alt))<p class="a-error">This image is missing a credit or alt text — fix it in the media library.</p>@endif
            @endif
            @break
        @case('multi')
            <div class="grid max-h-48 grid-cols-1 gap-1 overflow-y-auto rounded-md border border-slate-200 p-2 sm:grid-cols-2">
                @foreach ($f->recordOptions() as $v => $l)
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" value="{{ $v }}" wire:model="{{ $path }}" @disabled($dis) class="rounded border-slate-300 text-sky-700"> {{ $l }}</label>
                @endforeach
            </div>
            @break
        @case('morph')
            <select id="{{ $id }}" wire:model="{{ $path }}" @disabled($dis) class="a-input">
                <option value="">—</option>
                @foreach ($f->morphOptions() as $v => $l)
                    <option value="{{ $v }}">{{ $l }}</option>
                @endforeach
            </select>
            @break
        @case('list')
            <div class="space-y-2">
                @foreach (data_get($this, $path, []) as $i => $row)
                    <div class="flex flex-wrap items-end gap-2" wire:key="{{ $path }}-{{ $i }}">
                        @foreach ($f->sub as $s)
                            <div class="min-w-40 flex-1">@include('admin.field', ['f' => $s, 'path' => $path.'.'.$i.'.'.$s->key, 'disabled' => $dis])</div>
                        @endforeach
                        @unless ($dis)<button type="button" wire:click="removeRow('{{ $f->key }}', {{ $i }})" class="a-btn a-btn-danger" aria-label="Remove">✕</button>@endunless
                    </div>
                @endforeach
                @unless ($dis)<button type="button" wire:click="addRow('{{ $f->key }}')" class="a-btn">+ Add</button>@endunless
            </div>
            @break
        @case('rows')
            <div class="space-y-3">
                @foreach (data_get($this, $path, []) as $i => $row)
                    <div class="rounded-md border border-slate-200 bg-slate-50 p-3" wire:key="{{ $path }}-{{ $i }}">
                        <div class="mb-2 flex items-center justify-between text-xs font-semibold text-slate-500">
                            <span>#{{ $i + 1 }}</span>
                            @unless ($dis)
                            <span class="flex gap-1">
                                <button type="button" wire:click="moveRow('{{ $f->key }}', {{ $i }}, -1)" class="a-btn px-2 py-0.5" aria-label="Move up">↑</button>
                                <button type="button" wire:click="moveRow('{{ $f->key }}', {{ $i }}, 1)" class="a-btn px-2 py-0.5" aria-label="Move down">↓</button>
                                <button type="button" wire:click="removeRow('{{ $f->key }}', {{ $i }})" class="a-btn a-btn-danger px-2 py-0.5" aria-label="Remove">✕</button>
                            </span>
                            @endunless
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($f->sub as $s)
                                <div @class(['sm:col-span-2' => in_array($s->type, ['textarea', 'morph'])])>
                                    @include('admin.field', ['f' => $s, 'path' => $path.'.'.$i.'.'.$s->key, 'disabled' => $dis])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                @unless ($dis)<button type="button" wire:click="addRow('{{ $f->key }}')" class="a-btn">+ Add row</button>@endunless
            </div>
            @break
    @endswitch

    @if ($f->help)<p class="a-help">{{ $f->help }}</p>@endif
    @error($path)<p class="a-error">{{ $message }}</p>@enderror
</div>
