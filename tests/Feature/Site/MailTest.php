<?php

namespace Tests\Feature\Site;

use App\Enums\NewsList;
use App\Enums\Status;
use App\Mail\ConfirmSubscription;
use App\Mail\IssueMail;
use App\Mail\TestMail;
use App\Models\NewsletterIssue;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailTest extends TestCase
{
    use RefreshDatabase;

    public function test_newsletter_from_and_reply_to_defaults(): void
    {
        $this->assertSame('hello@news.cebunow.com', config('site.newsletter.from.address'));
        $this->assertSame('Cebu Now', config('site.newsletter.from.name'));
        $this->assertSame('admin@cebunow.com', config('site.newsletter.reply_to.address'));
        $this->assertSame('Cebu Now', config('site.newsletter.reply_to.name'));
    }

    public function test_mail_test_command_sends_a_plain_email(): void
    {
        Mail::fake();

        $this->artisan('mail:test', ['to' => 'admin@cebunow.com'])
            ->expectsOutputToContain('admin@cebunow.com')
            ->assertSuccessful();

        Mail::assertSent(TestMail::class, fn (TestMail $m) => $m->hasTo('admin@cebunow.com'));
    }

    public function test_mail_test_command_rejects_an_invalid_address(): void
    {
        Mail::fake();

        $this->artisan('mail:test', ['to' => 'not-an-email'])
            ->expectsOutputToContain('Invalid email address')
            ->assertFailed();

        Mail::assertNothingSent();
    }

    public function test_subscription_confirmation_uses_newsletter_from_and_reply_to(): void
    {
        Mail::fake();

        $this->post('/newsletter/subscribe', [
            'email' => 'reader@example.com',
            'lists' => ['this-week'],
            'consent' => '1',
        ])->assertRedirect();

        Mail::assertSent(ConfirmSubscription::class, function (ConfirmSubscription $m) {
            return $m->hasTo('reader@example.com')
                && $m->hasFrom(config('site.newsletter.from.address'), config('site.newsletter.from.name'))
                && $m->hasReplyTo(config('site.newsletter.reply_to.address'), config('site.newsletter.reply_to.name'));
        });
    }

    public function test_issue_mail_uses_newsletter_from_and_reply_to(): void
    {
        Mail::fake();

        $subscriber = Subscriber::create(['email' => 'a@example.com']);
        $issue = NewsletterIssue::create([
            'list' => NewsList::ThisWeek,
            'issue_number' => 1,
            'slug' => 'this-week-1',
            'subject' => 'This Week in Cebu #1',
            'sections' => [['heading' => 'Picks', 'body' => 'Hello']],
            'human_verified' => true,
            'status' => Status::Published,
            'published_at' => now()->subHour(),
            'send_at' => now()->subMinute(),
        ]);

        Mail::to($subscriber->email)->send(new IssueMail($issue, $subscriber));

        Mail::assertSent(IssueMail::class, function (IssueMail $m) use ($subscriber) {
            return $m->hasTo($subscriber->email)
                && $m->hasFrom(config('site.newsletter.from.address'), config('site.newsletter.from.name'))
                && $m->hasReplyTo(config('site.newsletter.reply_to.address'), config('site.newsletter.reply_to.name'));
        });
    }
}
