<div>
    <div class="adm-pagehead">
        <div>
            <h1 class="adm-h1">{{ $res::$plural }}</h1>
            <p class="adm-lede">{{ $rows->total() }} {{ \Illuminate\Support\Str::lower($rows->total() === 1 ? $res::$singular : $res::$plural) }}@if ($search !== '' || $status !== '' || $stale) matching your filters @endif</p>
        </div>
        <div class="adm-actions">
            @if (in_array($res::$slug, ['events', 'venues']))
                <a href="{{ route('admin.csv.export', $res::$slug) }}" class="a-btn">Export CSV</a>
                <a href="{{ route('admin.csv.import', $res::$slug) }}" wire:navigate class="a-btn">Import CSV</a>
            @endif
            <a href="{{ $res::url('create') }}" wire:navigate class="a-btn a-btn-primary">+ New {{ \Illuminate\Support\Str::lower($res::$singular) }}</a>
        </div>
    </div>

    @if ($res === \App\Admin\Resources\NewsletterIssueResource::class)
        <div class="adm-alert adm-alert--info" style="display:flex;flex-wrap:wrap;align-items:center;gap:10px">
            <strong>Build the next issue from published content:</strong>
            @foreach (['this-week' => 'This Week in Cebu', 'business-brief' => 'Cebu Business Brief'] as $l => $label)
                <form method="POST" action="{{ route('admin.newsletter.draft', $l) }}">@csrf<button class="a-btn a-btn-accent">+ {{ $label }}</button></form>
            @endforeach
        </div>
    @endif

    <div class="adm-toolbar">
        <label class="visually-hidden" for="q">Search</label>
        <input id="q" type="search" wire:model.live.debounce.300ms="search" placeholder="Search…" class="a-input" style="max-width:300px">
        @if ($res::usesWorkflow())
            <label class="visually-hidden" for="st">Status</label>
            <select id="st" wire:model.live="status" class="a-input" style="width:auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $s)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endforeach
            </select>
            <label style="display:flex;align-items:center;gap:8px;font-size:14px"><input type="checkbox" wire:model.live="stale"> Needs re-checking</label>
        @endif
    </div>

    <div class="a-card adm-table-box">
        <table class="adm-table">
            <thead>
                <tr>
                    @foreach ($res::columns() as $col)
                        <th scope="col" @if ($sort === $col['key']) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif>
                            @unless (str_contains($col['key'], '.'))
                                <button type="button" wire:click="sortBy('{{ $col['key'] }}')">{{ $col['label'] }} @if ($sort === $col['key'])<span aria-hidden="true">{{ $dir === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                            @else {{ $col['label'] }} @endunless
                        </th>
                    @endforeach
                    <th style="width:70px"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="row-{{ $row->getKey() }}">
                        @foreach ($res::columns() as $col)
                            <td>
                                @if (($col['type'] ?? '') === 'title')
                                    <a href="{{ $res::url('edit', $row->getKey()) }}" wire:navigate class="adm-title-link">{{ $res::recordTitle($row) }}</a>
                                @elseif (($col['type'] ?? '') === 'status')
                                    @include('admin.status-badge', ['status' => $row->status])
                                @else
                                    {{ $res::cell($row, $col) }}
                                @endif
                            </td>
                        @endforeach
                        <td style="text-align:right">
                            @if ($res::canDelete(auth()->user()))
                                <button type="button" wire:click="delete({{ $row->getKey() }})" wire:confirm="Delete this permanently?" style="background:none;border:0;cursor:pointer;font-size:13px;color:var(--danger-fg)">Delete</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($res::columns()) + 1 }}" class="adm-empty">
                        Nothing here yet.
                        <div style="margin-top:12px"><a href="{{ $res::url('create') }}" wire:navigate class="a-btn a-btn-primary">+ New {{ \Illuminate\Support\Str::lower($res::$singular) }}</a></div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px">{{ $rows->links() }}</div>
</div>
