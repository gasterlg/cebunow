<?php

namespace App\Newsletter;

use App\Enums\NewsList;
use App\Mail\ConfirmSubscription;
use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

/** Double opt-in subscription flow with a per-list consent record (Data Privacy Act, plan §13). */
class Subscriptions
{
    public function __construct(protected Provider $provider) {}

    /** @param list<NewsList> $lists */
    public function request(string $email, array $lists, ?string $sourcePage): Subscriber
    {
        $subscriber = Subscriber::firstOrCreate(['email' => mb_strtolower(trim($email))]);
        $pending = [];

        foreach ($lists as $list) {
            $sub = Subscription::firstOrNew(['subscriber_id' => $subscriber->id, 'list' => $list->value]);
            if ($sub->exists && $sub->isActive()) {
                continue; // already subscribed: send nothing, reveal nothing
            }
            $sub->fill([
                'source_page' => $sourcePage ? mb_substr($sourcePage, 0, 255) : null,
                'consented_at' => now(),
                'consent_text_version' => config('newsletter.consent_version'),
                'unsubscribed_at' => null,
                'confirmed_at' => null,
            ])->save();
            $pending[] = $list;
        }

        if ($pending) {
            Mail::to($subscriber->email)->send(new ConfirmSubscription(
                collect($pending)->mapWithKeys(fn (NewsList $l) => [$l->label() => URL::temporarySignedRoute(
                    'newsletter.confirm', now()->addDays(3), ['token' => $subscriber->token, 'list' => $l->value]
                )])->all()
            ));
        }

        return $subscriber;
    }

    public function confirm(string $token, NewsList $list): bool
    {
        $subscriber = Subscriber::where('token', $token)->first();
        $sub = $subscriber?->subscriptions()->where('list', $list->value)->first();
        if (! $sub) {
            return false;
        }
        if (! $sub->confirmed_at) {
            $sub->update(['confirmed_at' => now(), 'unsubscribed_at' => null]);
            $this->provider->subscribe($subscriber->email, $list->value);
        }

        return true;
    }

    public function unsubscribeAll(string $token): bool
    {
        $subscriber = Subscriber::where('token', $token)->first();
        if (! $subscriber) {
            return false;
        }
        foreach ($subscriber->subscriptions()->whereNull('unsubscribed_at')->get() as $sub) {
            $sub->update(['unsubscribed_at' => now()]);
            $this->provider->unsubscribe($subscriber->email, $sub->list->value);
        }

        return true;
    }
}
