<?php

namespace App\Livewire\Admin;

use App\Admin\Resources\EventResource;
use App\Enums\EventSource;
use App\Enums\Status;
use App\Models\Event;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Submissions extends Component
{
    public ?int $rejecting = null;

    public string $note = '';

    public function mount(): void
    {
        abort_unless(EventResource::allows(auth()->user()), 403);
    }

    public function startReject(int $id): void
    {
        $this->rejecting = $id;
        $this->note = '';
    }

    public function reject(): void
    {
        $e = Event::where('source', EventSource::Submission->value)->findOrFail($this->rejecting);
        $e->forceFill(['status' => Status::Archived, 'rejection_note' => mb_substr($this->note, 0, 1000)])->saveQuietly();
        $this->rejecting = null;
        session()->flash('status', 'Submission rejected and archived.');
    }

    public function spam(int $id): void
    {
        abort_unless(auth()->user()->canPublish(), 403);
        Event::where('source', EventSource::Submission->value)->whereKey($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.submissions', [
            'rows' => Event::where('source', EventSource::Submission->value)
                ->whereIn('status', [Status::Draft->value, Status::InReview->value, Status::ChangesRequested->value])
                ->oldest()->get(),
            'title' => 'Event submissions',
        ]);
    }
}
