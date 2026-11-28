<div>
    <h1 class="adm-h1">Event submissions</h1>
    <p class="mb-4 text-sm text-slate-600">Sent through the public form. Open one to check it (phone the organiser if needed), set “last checked”, tick verified, then publish. Nothing here is public until you do.</p>

    <div class="space-y-3">
        @forelse ($rows as $e)
            <div class="a-card p-4" wire:key="s-{{ $e->id }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold">{{ $e->title }} <span class="a-badge bg-slate-100 text-slate-700">{{ $e->category->label() }}</span></p>
                        <p class="text-sm text-slate-600">{{ \App\Support\Manila::format($e->start_at, 'D j M Y, g:ia') }} · {{ $e->venue_text }}</p>
                        <p class="mt-1 text-xs text-slate-500">From {{ $e->submitter_name }} · <a class="underline" href="mailto:{{ $e->submitter_email }}">{{ $e->submitter_email }}</a>@if ($e->organizer_text) · organiser: {{ $e->organizer_text }}@endif · received {{ $e->created_at->diffForHumans() }}</p>
                        @if ($e->description)<p class="mt-2 whitespace-pre-line text-sm">{{ \Illuminate\Support\Str::limit($e->description, 300) }}</p>@endif
                        @if ($e->ticket_url)<p class="mt-1 text-xs"><a class="text-sky-700 underline" target="_blank" rel="noopener ugc nofollow" href="{{ $e->ticket_url }}">{{ $e->ticket_url }}</a></p>@endif
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ \App\Admin\Resources\EventResource::url('edit', $e->id) }}" wire:navigate class="a-btn a-btn-primary">Review &amp; publish</a>
                        <button wire:click="startReject({{ $e->id }})" class="a-btn">Reject</button>
                        @if (auth()->user()->canPublish())<button wire:click="spam({{ $e->id }})" wire:confirm="Delete as spam?" class="a-btn a-btn-danger">Spam</button>@endif
                    </div>
                </div>
                @if ($rejecting === $e->id)
                    <div class="mt-3 rounded bg-slate-50 p-3">
                        <label class="a-label" for="note-{{ $e->id }}">Internal note (why rejected)</label>
                        <textarea id="note-{{ $e->id }}" wire:model="note" rows="2" class="a-input"></textarea>
                        <button wire:click="reject" class="a-btn a-btn-danger mt-2">Confirm reject</button>
                    </div>
                @endif
            </div>
        @empty
            <p class="a-card p-8 text-center text-slate-500">No submissions waiting. 🎉</p>
        @endforelse
    </div>
</div>
