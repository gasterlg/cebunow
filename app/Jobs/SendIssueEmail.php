<?php

namespace App\Jobs;

use App\Mail\IssueMail;
use App\Models\NewsletterIssue;
use App\Models\Subscriber;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendIssueEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public int $issueId, public int $subscriberId) {}

    public function handle(): void
    {
        $issue = NewsletterIssue::findOrFail($this->issueId);
        $subscriber = Subscriber::findOrFail($this->subscriberId);
        $delivery = $issue->deliveries()->where('subscriber_id', $subscriber->id)->first();

        if (! $delivery || $delivery->sent_at) {
            return; // already sent: retries are safe
        }

        // Re-check consent at send time: they may have unsubscribed since the batch was queued.
        $sub = $subscriber->subscriptions()->where('list', $issue->list->value)->first();
        if (! $sub?->isActive()) {
            $delivery->update(['error' => 'not active']);

            return;
        }

        Mail::to($subscriber->email)->send(new IssueMail($issue, $subscriber));
        $delivery->update(['sent_at' => now(), 'error' => null]);
    }

    public function failed(\Throwable $e): void
    {
        NewsletterIssue::find($this->issueId)?->deliveries()
            ->where('subscriber_id', $this->subscriberId)->update(['error' => mb_substr($e->getMessage(), 0, 250)]);
    }
}
