<?php

namespace App\Console\Commands;

use App\Enums\Status;
use App\Jobs\SendIssueEmail;
use App\Models\NewsletterIssue;
use App\Models\Subscription;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('newsletter:send')]
#[Description('Queue emails for published issues whose send time has arrived')]
class SendNewsletters extends Command
{
    public function handle(): int
    {
        $issues = NewsletterIssue::query()
            ->where('status', Status::Published->value)
            ->whereNull('sent_at')
            ->whereNotNull('send_at')->where('send_at', '<=', now())
            ->get();

        foreach ($issues as $issue) {
            // Claim the issue first so two overlapping runs can't double-send.
            $claimed = NewsletterIssue::whereKey($issue->id)->whereNull('sent_at')->update(['sent_at' => now()]);
            if (! $claimed) {
                continue;
            }

            $count = 0;
            Subscription::query()->where('list', $issue->list->value)
                ->whereNotNull('confirmed_at')->whereNull('unsubscribed_at')
                ->chunkById(500, function ($subs) use ($issue, &$count) {
                    foreach ($subs as $sub) {
                        $issue->deliveries()->firstOrCreate(['subscriber_id' => $sub->subscriber_id]);
                        SendIssueEmail::dispatch($issue->id, $sub->subscriber_id);
                        $count++;
                    }
                });

            $issue->update(['recipients_count' => $count]);
            $this->info("Issue #{$issue->issue_number} ({$issue->list->value}): queued {$count} email(s).");
        }

        return self::SUCCESS;
    }
}
