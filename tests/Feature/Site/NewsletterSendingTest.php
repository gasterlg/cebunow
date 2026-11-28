<?php

namespace Tests\Feature\Site;

use App\Enums\NewsList;
use App\Enums\PickSetType;
use App\Enums\Role;
use App\Enums\Status;
use App\Jobs\SendIssueEmail;
use App\Mail\IssueMail;
use App\Models\Event;
use App\Models\NewsletterIssue;
use App\Models\PickSet;
use App\Models\Subscriber;
use App\Models\Subscription;
use App\Models\User;
use App\Newsletter\IssueBuilder;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NewsletterSendingTest extends TestCase
{
    use RefreshDatabase;

    private function subscriber(string $email, NewsList $list = NewsList::ThisWeek, bool $confirmed = true, bool $unsub = false): Subscriber
    {
        $s = Subscriber::create(['email' => $email]);
        Subscription::create(['subscriber_id' => $s->id, 'list' => $list->value, 'consented_at' => now(),
            'confirmed_at' => $confirmed ? now() : null, 'unsubscribed_at' => $unsub ? now() : null]);

        return $s;
    }

    private function issue(array $over = []): NewsletterIssue
    {
        return NewsletterIssue::create($over + [
            'list' => NewsList::ThisWeek, 'issue_number' => 1, 'slug' => 'this-week-1', 'subject' => 'This Week in Cebu #1',
            'sections' => [['heading' => 'Picks', 'body' => '1. **[Jazz](https://example.com/j)**']],
            'human_verified' => true, 'status' => Status::Published, 'published_at' => now()->subHour(), 'send_at' => now()->subMinute(),
        ]);
    }

    public function test_only_confirmed_active_subscribers_of_that_list_are_queued(): void
    {
        Queue::fake();
        $a = $this->subscriber('a@example.com');
        $this->subscriber('pending@example.com', confirmed: false);
        $this->subscriber('gone@example.com', unsub: true);
        $this->subscriber('other@example.com', NewsList::BusinessBrief);
        $issue = $this->issue();

        $this->artisan('newsletter:send')->assertSuccessful();

        Queue::assertPushed(SendIssueEmail::class, 1);
        Queue::assertPushed(SendIssueEmail::class, fn ($j) => $j->subscriberId === $a->id);
        $this->assertNotNull($issue->fresh()->sent_at);
        $this->assertSame(1, $issue->fresh()->recipients_count);
    }

    public function test_an_issue_is_never_sent_twice(): void
    {
        Queue::fake();
        $this->subscriber('a@example.com');
        $this->issue();

        $this->artisan('newsletter:send');
        $this->artisan('newsletter:send');

        Queue::assertPushed(SendIssueEmail::class, 1);
    }

    public function test_unpublished_or_future_issues_are_not_sent(): void
    {
        Queue::fake();
        $this->subscriber('a@example.com');
        $this->issue(['status' => Status::Draft, 'slug' => 'd', 'issue_number' => 1]);
        $this->issue(['send_at' => now()->addDay(), 'slug' => 'f', 'issue_number' => 2]);

        $this->artisan('newsletter:send');

        Queue::assertNothingPushed();
    }

    public function test_job_sends_email_with_unsubscribe_headers_and_is_idempotent(): void
    {
        Mail::fake();
        $s = $this->subscriber('a@example.com');
        $issue = $this->issue();
        $issue->deliveries()->create(['subscriber_id' => $s->id]);

        (new SendIssueEmail($issue->id, $s->id))->handle();
        (new SendIssueEmail($issue->id, $s->id))->handle(); // retry

        Mail::assertSent(IssueMail::class, 1);
        Mail::assertSent(IssueMail::class, function (IssueMail $m) use ($s) {
            $headers = $m->headers()->text;
            $this->assertStringContainsString($s->token, $headers['List-Unsubscribe']);
            $this->assertSame('List-Unsubscribe=One-Click', $headers['List-Unsubscribe-Post']);
            $html = $m->render();
            $this->assertStringContainsString('Unsubscribe in one click', $html);
            $this->assertStringContainsString('href="https://example.com/j"', $html);

            return true;
        });
    }

    public function test_someone_who_unsubscribed_after_queueing_gets_nothing(): void
    {
        Mail::fake();
        $s = $this->subscriber('a@example.com');
        $issue = $this->issue();
        $issue->deliveries()->create(['subscriber_id' => $s->id]);
        $s->subscriptions()->update(['unsubscribed_at' => now()]);

        (new SendIssueEmail($issue->id, $s->id))->handle();

        Mail::assertNothingSent();
    }

    public function test_one_click_unsubscribe_post_works_without_csrf(): void
    {
        $s = $this->subscriber('a@example.com');

        $this->post("/newsletter/unsubscribe/{$s->token}", ['List-Unsubscribe' => 'One-Click'])->assertOk();

        $this->assertNotNull($s->subscriptions()->first()->unsubscribed_at);
    }

    public function test_builder_drafts_this_week_from_published_picks(): void
    {
        $event = Event::create(['title' => 'Sunset Jazz', 'category' => 'concert', 'start_at' => now()->addDay(), 'why_go' => 'Free jazz',
            'human_verified' => true, 'last_checked_at' => now(), 'status' => Status::Published, 'published_at' => now()->subHour()]);
        $set = PickSet::create(['type' => PickSetType::Week, 'week_start' => now('Asia/Manila')->startOfWeek()->toDateString(),
            'status' => Status::Draft, 'human_verified' => true, 'last_checked_at' => now()]);
        $set->items()->create(['item_type' => 'event', 'item_id' => $event->id, 'position' => 0]);
        $set->update(['status' => Status::Published]);

        $draft = app(IssueBuilder::class)->draft(NewsList::ThisWeek);

        $this->assertSame(Status::Draft, $draft->status);
        $this->assertSame(1, $draft->issue_number);
        $this->assertSame('this-week-1', $draft->slug);
        $this->assertStringContainsString('Sunset Jazz', $draft->sections[0]['body']);
        $this->assertStringContainsString($event->url(), $draft->sections[0]['body']);
        $this->assertSame(2, app(IssueBuilder::class)->draft(NewsList::ThisWeek)->issue_number);
    }

    public function test_send_time_defaults_to_the_next_thursday_0700_or_monday_0700_manila(): void
    {
        $b = new IssueBuilder;
        $wed = CarbonImmutable::parse('2026-11-25 12:00', 'Asia/Manila');

        $this->assertSame('2026-11-26 07:00', $b->nextSendAt(NewsList::ThisWeek, $wed)->timezone('Asia/Manila')->format('Y-m-d H:i'));
        $this->assertSame('2026-11-30 07:00', $b->nextSendAt(NewsList::BusinessBrief, $wed)->timezone('Asia/Manila')->format('Y-m-d H:i'));
        $thuLate = CarbonImmutable::parse('2026-11-26 08:00', 'Asia/Manila');
        $this->assertSame('2026-12-03 07:00', $b->nextSendAt(NewsList::ThisWeek, $thuLate)->timezone('Asia/Manila')->format('Y-m-d H:i'));
    }

    public function test_admin_generates_a_draft_and_sends_a_test(): void
    {
        Mail::fake();
        $editor = User::factory()->create(['role' => Role::Editor]);
        $this->actingAs($editor);

        $this->post('/admin/newsletter/draft/this-week')->assertRedirect();
        $issue = NewsletterIssue::first();
        $this->assertNotNull($issue);

        $this->post("/admin/newsletter/{$issue->id}/test")->assertRedirect();
        Mail::assertSent(IssueMail::class, fn ($m) => $m->hasTo($editor->email) && $m->test);

        $this->actingAs(User::factory()->create(['role' => Role::Writer]))
            ->post('/admin/newsletter/draft/this-week')->assertForbidden();
    }
}
