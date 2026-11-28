<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Resources\NewsletterIssueResource;
use App\Enums\NewsList;
use App\Http\Controllers\Controller;
use App\Mail\IssueMail;
use App\Models\NewsletterIssue;
use App\Models\Subscriber;
use App\Newsletter\IssueBuilder;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    protected function authorizeAdmin(): void
    {
        abort_unless(NewsletterIssueResource::allows(auth()->user()), 403);
    }

    public function draft(string $list, IssueBuilder $builder)
    {
        $this->authorizeAdmin();
        $issue = $builder->draft(NewsList::from($list));

        return redirect(NewsletterIssueResource::url('edit', $issue->id))
            ->with('status', 'Draft built from this week’s content. Edit it, tick “verified”, then publish — it sends at the time you set.');
    }

    public function test(NewsletterIssue $issue)
    {
        $this->authorizeAdmin();
        // A throw-away subscriber object (not saved) so the unsubscribe link renders but points nowhere real.
        $me = new Subscriber(['email' => auth()->user()->email, 'token' => 'test-preview']);
        Mail::to(auth()->user()->email)->send(new IssueMail($issue, $me, test: true));

        return back()->with('status', 'Test email sent to '.auth()->user()->email.'.');
    }
}
