<?php

namespace App\Livewire\Admin;

use App\Admin\Resources\ArticleResource;
use App\Admin\Resources\EventResource;
use App\Admin\Resources\InterviewResource;
use App\Admin\Resources\PickSetResource;
use App\Admin\Resources\Registry;
use App\Admin\Resources\VenueResource;
use App\Enums\Status;
use App\Models\Event;
use App\Models\NewsletterIssue;
use App\Models\Subscription;
use App\Support\HomepageStatus;
use App\Support\Manila;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $queues = [];
        $stale = [];

        foreach (Registry::for($user) as $r) {
            if (! $r::usesWorkflow()) {
                continue;
            }
            $queues[] = [
                'r' => $r,
                'drafts' => $r::query()->where('status', Status::Draft->value)->count(),
                'inReview' => $r::query()->where('status', Status::InReview->value)->count(),
                'changes' => $r::query()->where('status', Status::ChangesRequested->value)->count(),
            ];

            $days = config('site.stale_days.'.strtolower(class_basename($r::$model)));
            if ($days && Schema::hasColumn((new ($r::$model))->getTable(), 'last_checked_at')) {
                $n = $r::query()->where('status', Status::Published->value)
                    ->where(fn ($q) => $q->whereNull('last_checked_at')->orWhere('last_checked_at', '<', now()->subDays($days)))->count();
                if ($n) {
                    $stale[] = ['r' => $r, 'n' => $n, 'days' => $days];
                }
            }
        }

        $canSeeAudience = $user->canPublish();
        $nextIssue = $canSeeAudience
            ? NewsletterIssue::whereNull('sent_at')->whereIn('status', ['draft', 'in_review', 'approved', 'scheduled', 'published'])->orderBy('send_at')->first()
            : null;

        $hour = (int) Manila::now()->format('G');

        return view('livewire.admin.dashboard', [
            'title' => 'Dashboard',
            'greeting' => $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening'),
            'queues' => $queues,
            'stale' => $stale,
            'inReview' => collect($queues)->sum('inReview'),
            'changes' => collect($queues)->sum('changes'),
            'staleTotal' => collect($stale)->sum('n'),
            'submissions' => EventResource::allows($user)
                ? Event::where('source', 'submission')->whereIn('status', ['draft', 'in_review', 'changes_requested'])->count() : null,
            'subscribers' => $canSeeAudience ? Subscription::whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->count() : null,
            'views7' => $canSeeAudience ? (int) DB::table('page_views')->where('day', '>=', now(config('site.timezone'))->subDays(6)->toDateString())->sum('views') : null,
            'nextIssue' => $nextIssue,
            'homepageStale' => HomepageStatus::isStale(),
            'deadline' => HomepageStatus::deadline(),
            'quick' => collect([
                ArticleResource::class => 'New article', InterviewResource::class => 'New interview', EventResource::class => 'New event',
                PickSetResource::class => 'This week’s picks', VenueResource::class => 'New venue',
            ])->filter(fn ($label, $r) => $r::allows($user)),
        ]);
    }
}
