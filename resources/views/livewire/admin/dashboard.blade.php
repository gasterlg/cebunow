<div>
    <div class="adm-pagehead">
        <div>
            <div class="adm-eyebrow">{{ \App\Support\Manila::weekLabel() }}</div>
            <h1 class="adm-h1">{{ $greeting }}, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}.</h1>
            <p class="adm-lede">Here’s what needs a human today.</p>
        </div>
    </div>

    @if ($homepageStale)
        <div class="adm-alert adm-alert--danger" role="alert">
            <strong>The homepage is stale.</strong> This week’s picks were due {{ $deadline->format('l H:i') }} (Manila) and aren’t published. A stale homepage costs trust.
            @if (\App\Admin\Resources\PickSetResource::allows(auth()->user()))
                <a href="{{ \App\Admin\Resources\PickSetResource::url('create') }}" wire:navigate class="a-btn a-btn-primary" style="margin-left:8px">Create this week’s picks</a>
            @endif
        </div>
    @endif

    <div class="adm-tiles">
        <a href="{{ route('admin.verification') }}" wire:navigate class="adm-tile {{ $staleTotal ? 'adm-tile--alert' : '' }}">
            <div class="adm-tile__label">Needs re-checking</div><div class="adm-tile__value">{{ $staleTotal }}</div><div class="adm-tile__hint">live items past their check window</div>
        </a>
        <div class="adm-tile">
            <div class="adm-tile__label">In review</div><div class="adm-tile__value">{{ $inReview }}</div><div class="adm-tile__hint">waiting for an editor</div>
        </div>
        <div class="adm-tile {{ $changes ? 'adm-tile--alert' : '' }}">
            <div class="adm-tile__label">Changes requested</div><div class="adm-tile__value">{{ $changes }}</div><div class="adm-tile__hint">sent back to writers</div>
        </div>
        @if (! is_null($submissions))
            <a href="{{ route('admin.submissions') }}" wire:navigate class="adm-tile {{ $submissions ? 'adm-tile--alert' : '' }}">
                <div class="adm-tile__label">Event submissions</div><div class="adm-tile__value">{{ $submissions }}</div><div class="adm-tile__hint">waiting to be checked</div>
            </a>
        @endif
        @if (! is_null($subscribers))
            <a href="{{ route('admin.analytics') }}" wire:navigate class="adm-tile">
                <div class="adm-tile__label">Subscribers</div><div class="adm-tile__value">{{ number_format($subscribers) }}</div><div class="adm-tile__hint">{{ number_format($views7) }} page views, last 7 days</div>
            </a>
        @endif
    </div>

    <div class="adm-grid">
        <div>
            <section class="a-card adm-panel">
                <h2>Editorial queue</h2>
                <div class="adm-table-box">
                    <table class="adm-table" style="min-width:480px">
                        <thead><tr><th>Type</th><th>Drafts</th><th>In review</th><th>Changes requested</th></tr></thead>
                        <tbody>
                            @foreach ($queues as $q)
                                <tr>
                                    <td><a class="adm-title-link" wire:navigate href="{{ $q['r']::url() }}">{{ $q['r']::$plural }}</a></td>
                                    <td>{{ $q['drafts'] }}</td>
                                    <td>@if ($q['inReview'])<a class="a-badge a-badge--in_review" wire:navigate href="{{ $q['r']::url() }}?status=in_review">{{ $q['inReview'] }}</a>@else<span style="color:var(--fog)">0</span>@endif</td>
                                    <td>@if ($q['changes'])<a class="a-badge a-badge--changes_requested" wire:navigate href="{{ $q['r']::url() }}?status=changes_requested">{{ $q['changes'] }}</a>@else<span style="color:var(--fog)">0</span>@endif</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="a-card adm-panel">
                <h2>Stale content</h2>
                @forelse ($stale as $s)
                    <div class="adm-stat-row">
                        <span><strong>{{ $s['n'] }}</strong> {{ \Illuminate\Support\Str::lower($s['r']::$plural) }} not checked in {{ $s['days'] }}+ days</span>
                        <a class="a-btn" wire:navigate href="{{ $s['r']::url() }}?stale=1&status=published">Review</a>
                    </div>
                @empty
                    <p style="margin:0;color:var(--muted)">Everything published has been checked recently. 🎉</p>
                @endforelse
            </section>
        </div>

        <div>
            @if ($quick->isNotEmpty())
                <section class="a-card adm-panel">
                    <h2>Quick actions</h2>
                    <div class="adm-quick">
                        @foreach ($quick as $r => $label)<a href="{{ $r::url('create') }}" wire:navigate><span>{{ $label }}</span><span aria-hidden="true">+</span></a>@endforeach
                        <a href="{{ route('admin.media') }}" wire:navigate><span>Upload media</span><span aria-hidden="true">↑</span></a>
                    </div>
                </section>
            @endif

            @if (auth()->user()->canPublish())
                <section class="a-card adm-panel">
                    <h2>Next newsletter</h2>
                    @if ($nextIssue)
                        <p style="margin:0 0 4px;font-weight:600">{{ $nextIssue->subject }}</p>
                        <p style="margin:0 0 12px;color:var(--muted)">
                            {{ $nextIssue->send_at ? 'Sends '.\App\Support\Manila::format($nextIssue->send_at, 'D j M, g:ia') : 'No send time set' }}
                            · @include('admin.status-badge', ['status' => $nextIssue->status])
                        </p>
                        <a class="a-btn" wire:navigate href="{{ \App\Admin\Resources\NewsletterIssueResource::url('edit', $nextIssue->id) }}">Open issue</a>
                    @else
                        <p style="margin:0 0 12px;color:var(--muted)">No issue in preparation.</p>
                        <a class="a-btn a-btn-primary" wire:navigate href="{{ \App\Admin\Resources\NewsletterIssueResource::url() }}">Build the next issue</a>
                    @endif
                </section>
            @endif
        </div>
    </div>
</div>
