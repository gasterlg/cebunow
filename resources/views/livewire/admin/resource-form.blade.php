<div>
    <div class="adm-pagehead">
        <div>
            <a href="{{ $res::url() }}" wire:navigate class="adm-crumb">← {{ $res::$plural }}</a>
            <h1 class="adm-h1">{{ $title }}</h1>
        </div>
        @if ($model->exists && $res::usesWorkflow())
            <div class="adm-actions" style="align-items:center">
                @include('admin.status-badge', ['status' => $model->status])
                @if ($model->last_checked_at ?? false)
                    <span style="font-size:13px;color:var(--muted)">checked {{ $model->last_checked_at->timezone(config('site.timezone'))->format('j M Y') }}</span>
                @endif
            </div>
        @endif
    </div>

    @if ($model instanceof \App\Models\NewsletterIssue && $model->exists)
        <div class="adm-alert adm-alert--info" style="display:flex;flex-wrap:wrap;align-items:center;gap:12px">
            @if ($model->sent_at)
                <span style="font-weight:600">✓ Sent {{ \App\Support\Manila::format($model->sent_at, 'j M Y H:i') }} to {{ $model->recipients_count }} subscriber(s).</span>
            @else
                <span>Will be queued at <b>{{ $model->send_at ? \App\Support\Manila::format($model->send_at, 'D j M Y H:i') : '— no send time set —' }}</b> (Manila) once the issue is <b>Published</b>.</span>
            @endif
            <form method="POST" action="{{ route('admin.newsletter.test', $model) }}" class="ml-auto">@csrf<button class="a-btn">Send test to me</button></form>
        </div>
    @endif

    @error('status')
        <div class="adm-alert adm-alert--danger" role="alert">
            <p style="margin:0 0 4px;font-weight:700">This can’t go live yet:</p>
            <ul style="margin:0 0 0 18px;padding:0;list-style:disc">@foreach ($errors->get('status') as $m)<li>{{ $m }}</li>@endforeach</ul>
        </div>
    @enderror

    @if ($errors->any() && ! $errors->has('status'))
        <div class="adm-alert adm-alert--danger" role="alert">Please fix the highlighted fields.</div>
    @endif

    @unless ($canEdit)
        <div class="adm-alert adm-alert--warn">This item is {{ $model->status?->label() ?? 'locked' }} — only an editor can change it.</div>
    @endunless

    <form wire:submit="save" class="space-y-6">
        @foreach ($sections as $heading => $fields)
            <section class="a-card" style="padding:24px">
                <h2 class="adm-section-title">{{ $heading }}</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($fields as $f)
                        <div @class(['sm:col-span-2' => ! $f->half])>
                            @include('admin.field', ['f' => $f, 'path' => 'data.'.$f->key, 'disabled' => ! $canEdit])
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        @if ($canEdit)
            <div class="adm-actionbar">
                <button type="submit" class="a-btn a-btn-primary" wire:loading.attr="disabled">Save</button>

                @if ($model->exists && array_key_exists('last_checked_at', $data))
                    <button type="button" wire:click="markChecked" class="a-btn">✓ Mark checked now</button>
                @endif

                @foreach ($transitions as $t)
                    <button type="button" wire:click="moveTo('{{ $t->value }}')"
                            @class(['a-btn', 'a-btn-accent' => in_array($t->value, ['published', 'scheduled']), 'a-btn-primary' => $t->value === 'in_review' || ($t->value === 'approved' && $model->status === \App\Enums\Status::InReview)])>
                        {{ $t->actionLabel($model->status) }}
                    </button>
                @endforeach

                <span class="grow"></span>
                @if ($canDelete)
                    <button type="button" wire:click="destroy" wire:confirm="Delete this permanently?" class="a-btn a-btn-danger">Delete</button>
                @endif
            </div>
        @endif
    </form>

    @if ($revisions->isNotEmpty())
        <section class="a-card" style="margin-top:32px;padding:24px">
            <h2 class="adm-section-title">Revision history</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach ($revisions as $rev)
                    <li class="py-2">
                        <span class="text-slate-500">{{ $rev->created_at->timezone(config('site.timezone'))->format('j M Y H:i') }}</span>
                        · {{ $rev->user?->name ?? 'system' }} changed
                        <span class="font-mono text-xs">{{ implode(', ', array_keys($rev->changes)) }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
