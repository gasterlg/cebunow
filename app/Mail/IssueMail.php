<?php

namespace App\Mail;

use App\Models\NewsletterIssue;
use App\Models\Subscriber;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

class IssueMail extends Mailable
{
    public string $unsubscribeUrl;

    public function __construct(public NewsletterIssue $issue, public Subscriber $subscriber, public bool $test = false)
    {
        $this->unsubscribeUrl = route('newsletter.unsubscribe', $subscriber->token);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('site.newsletter.from.address'), config('site.newsletter.from.name')),
            replyTo: [
                new Address(config('site.newsletter.reply_to.address'), config('site.newsletter.reply_to.name')),
            ],
            subject: ($this->test ? '[TEST] ' : '').$this->issue->subject,
        );
    }

    public function headers(): Headers
    {
        // RFC 8058 one-click unsubscribe so mail clients show their own "Unsubscribe" button.
        return new Headers(text: [
            'List-Unsubscribe' => '<'.route('newsletter.unsubscribe.do', $this->subscriber->token).'>',
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ]);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.issue', text: 'mail.issue-text');
    }
}
