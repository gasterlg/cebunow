<div>
    <a href="{{ $res::url() }}" wire:navigate class="text-sm text-sky-700 hover:underline">← {{ $res::$plural }}</a>
    <h1 class="adm-h1">Import {{ $res::$plural }} from CSV</h1>
    <p class="mb-4 text-sm text-slate-600">Rows become <b>drafts</b> (never verified or published). Existing drafts with the same slug are updated; published items are skipped — edit those in the admin. Times are Manila time, <code>YYYY-MM-DD HH:MM</code>. Max 2,000 rows / 2 MB.</p>

    <div class="a-card mb-4 p-4 text-sm">
        <p class="mb-1 font-semibold">Columns</p>
        <p class="font-mono text-xs text-slate-600">{{ implode(', ', $columns) }}</p>
        <p class="mt-2"><a class="text-sky-700 underline" href="{{ route('admin.csv.template', $resource) }}">Download an empty template</a> · <a class="text-sky-700 underline" href="{{ route('admin.csv.export', $resource) }}">Export current data</a></p>
    </div>

    @if ($done && $report)
        <div class="adm-alert adm-alert--ok">Imported: <b>{{ $report['created'] }}</b> created, <b>{{ $report['updated'] }}</b> updated. Next: verify and publish them from the list.</div>
    @endif

    <div class="a-card mb-4 p-4">
        <label class="a-label" for="csv">CSV file</label>
        <input id="csv" type="file" wire:model="file" accept=".csv,text/csv" class="a-input">
        <div wire:loading wire:target="file" class="a-help">Reading…</div>
        @error('file')<p class="a-error">{{ $message }}</p>@enderror
        @if ($fileError)<p class="a-error">{{ $fileError }}</p>@endif
    </div>

    @if ($report && ! $done)
        <div class="a-card p-4 text-sm">
            <p class="mb-2 font-semibold">Preview (nothing saved yet)</p>
            <p>✅ {{ $report['created'] }} new · ✏️ {{ $report['updated'] }} to update · ⏭ {{ count($report['skipped']) }} skipped · ❌ {{ count($report['errors']) }} with errors</p>
            @foreach ($report['skipped'] as $s)<p class="mt-1 text-slate-600">{{ $s }}</p>@endforeach
            @if ($report['errors'])
                <ul class="mt-3 space-y-1 text-red-700">@foreach (array_slice($report['errors'], 0, 30, true) as $line => $errs)<li>Line {{ $line }}: {{ implode('; ', $errs) }}</li>@endforeach</ul>
                @if (count($report['errors']) > 30)<p class="text-xs text-slate-500">…and {{ count($report['errors']) - 30 }} more.</p>@endif
                <p class="mt-2 text-xs text-slate-600">Rows with errors are skipped; the rest import.</p>
            @endif
            @if ($report['created'] + $report['updated'] > 0)
                <button wire:click="commit" wire:loading.attr="disabled" class="a-btn a-btn-primary mt-4">Import {{ $report['created'] + $report['updated'] }} row(s)</button>
            @endif
        </div>
    @endif
</div>
