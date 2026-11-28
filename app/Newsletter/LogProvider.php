<?php

namespace App\Newsletter;

use Illuminate\Support\Facades\Log;

/** Default driver until an ESP is chosen: records what would be synced. */
class LogProvider implements Provider
{
    public function subscribe(string $email, string $list): void
    {
        Log::info('newsletter.subscribe', ['email_hash' => sha1($email), 'list' => $list]);
    }

    public function unsubscribe(string $email, string $list): void
    {
        Log::info('newsletter.unsubscribe', ['email_hash' => sha1($email), 'list' => $list]);
    }
}
