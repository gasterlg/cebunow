<?php

namespace App\Console\Commands;

use App\Mail\TestMail;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

#[Signature('mail:test {to}')]
#[Description('Send a plain test email using the default mailer')]
class SendTestMail extends Command
{
    public function handle(): int
    {
        $to = (string) $this->argument('to');

        if (! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->error("Invalid email address: {$to}");

            return self::FAILURE;
        }

        try {
            Mail::to($to)->send(new TestMail);
        } catch (Throwable $e) {
            $this->error('Failed to send test email: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Test email sent to {$to} via ".config('mail.default').' from '.config('mail.from.address').'.');

        return self::SUCCESS;
    }
}
