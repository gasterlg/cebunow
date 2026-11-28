<?php

namespace App\Http\Controllers\Site;

use App\Enums\NewsList;
use App\Http\Controllers\Controller;
use App\Models\NewsletterIssue;
use App\Newsletter\Subscriptions;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index()
    {
        return view('site.newsletter.index', ['lists' => NewsList::cases()]);
    }

    public function list(string $list)
    {
        $list = NewsList::from($list);

        return view('site.newsletter.list', [
            'list' => $list,
            'issues' => NewsletterIssue::visible()->where('list', $list->value)->latest('published_at')->paginate(20),
        ]);
    }

    public function issue(string $list, string $slug)
    {
        $issue = NewsletterIssue::visible()->where('list', $list)->where('slug', $slug)->with('partner')->firstOrFail();

        return view('site.newsletter.issue', ['issue' => $issue]);
    }

    public function subscribe(Request $r, Subscriptions $subs)
    {
        $data = $r->validate([
            'email' => ['required', 'email:rfc', 'max:190'],
            'lists' => ['required', 'array', 'min:1'],
            'lists.*' => ['in:'.implode(',', array_column(NewsList::cases(), 'value'))],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'], // honeypot
        ], ['consent.accepted' => 'Please tick the box to agree to receive the newsletter.', 'lists.required' => 'Pick at least one newsletter.']);

        $subs->request($data['email'], array_map(fn ($l) => NewsList::from($l), $data['lists']), url()->previous());

        return redirect()->route('newsletter.index')->with('subscribed', true);
    }

    public function confirm(string $token, string $list, Subscriptions $subs)
    {
        $ok = $subs->confirm($token, NewsList::from($list));

        return view('site.newsletter.confirmed', ['ok' => $ok, 'list' => NewsList::from($list)]);
    }

    public function unsubscribeForm(string $token)
    {
        return view('site.newsletter.unsubscribe', ['token' => $token, 'done' => false]);
    }

    public function unsubscribe(string $token, Subscriptions $subs)
    {
        $subs->unsubscribeAll($token);

        return view('site.newsletter.unsubscribe', ['token' => $token, 'done' => true]);
    }
}
