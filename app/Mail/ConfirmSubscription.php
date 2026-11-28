<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ConfirmSubscription extends Mailable
{
    /** @param array<string,string> $links list label => signed confirm URL */
    public function __construct(public array $links) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Confirm your subscription to '.config('site.name'));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.confirm-subscription');
    }
}
