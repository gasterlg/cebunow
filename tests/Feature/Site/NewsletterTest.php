<?php

namespace Tests\Feature\Site;

use App\Mail\ConfirmSubscription;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    private function signup(array $over = [])
    {
        return $this->post('/newsletter/subscribe', $over + ['email' => 'Reader@Example.com', 'lists' => ['this-week', 'business-brief'], 'consent' => '1']);
    }

    public function test_double_opt_in_flow_with_consent_record(): void
    {
        Mail::fake();

        $this->signup()->assertRedirect(route('newsletter.index'));

        $s = Subscriber::firstWhere('email', 'reader@example.com');
        $this->assertNotNull($s);
        $this->assertSame(2, $s->subscriptions()->count());
        $sub = $s->subscriptions()->first();
        $this->assertNotNull($sub->consented_at);
        $this->assertNotNull($sub->consent_text_version);
        $this->assertNull($sub->confirmed_at, 'not active until confirmed');

        Mail::assertSent(ConfirmSubscription::class, function ($m) use ($s) {
            $this->assertCount(2, $m->links);
            $first = array_values($m->links)[0];
            $this->get($first)->assertOk()->assertSee('You’re in');

            return $m->hasTo($s->email);
        });

        $this->assertSame(1, $s->subscriptions()->whereNotNull('confirmed_at')->count());
    }

    public function test_requires_consent_and_a_list(): void
    {
        Mail::fake();

        $this->signup(['consent' => null])->assertSessionHasErrors('consent');
        $this->signup(['lists' => []])->assertSessionHasErrors('lists');
        $this->signup(['email' => 'nope'])->assertSessionHasErrors('email');
        Mail::assertNothingSent();
    }

    public function test_honeypot_blocks_bots(): void
    {
        Mail::fake();
        $this->signup(['website' => 'http://spam'])->assertSessionHasErrors('website');
        Mail::assertNothingSent();
    }

    public function test_confirm_link_must_be_signed(): void
    {
        $this->get('/newsletter/confirm/abc/this-week')->assertForbidden();
    }

    public function test_one_click_unsubscribe(): void
    {
        Mail::fake();
        $this->signup(['lists' => ['this-week']]);
        $s = Subscriber::first();
        $s->subscriptions()->update(['confirmed_at' => now()]);

        $this->get(route('newsletter.unsubscribe', $s->token))->assertOk()->assertSee('Unsubscribe');
        $this->post(route('newsletter.unsubscribe.do', $s->token))->assertOk()->assertSee('unsubscribed');

        $this->assertNotNull($s->subscriptions()->first()->unsubscribed_at);
    }

    public function test_resubscribing_an_active_subscriber_sends_nothing(): void
    {
        Mail::fake();
        $this->signup(['lists' => ['this-week']]);
        Subscriber::first()->subscriptions()->update(['confirmed_at' => now()]);
        Mail::fake();

        $this->signup(['lists' => ['this-week']])->assertRedirect();
        Mail::assertNothingSent();
    }
}
