<?php

namespace App\Console\Commands;

use App\Enums\Status;
use App\Models\Area;
use App\Models\Article;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\NewsletterIssue;
use App\Models\Page;
use App\Models\PickSet;
use App\Models\RankingList;
use App\Models\Venue;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

#[Signature('content:publish-scheduled')]
#[Description('Publish all scheduled content whose publish time has arrived')]
class PublishScheduled extends Command
{
    public function handle(): int
    {
        $count = 0;
        foreach ([Article::class, Event::class, Interview::class, Venue::class, Development::class,
            RankingList::class, Page::class, Area::class, PickSet::class, NewsletterIssue::class] as $class) {
            $class::query()->where('status', Status::Scheduled->value)->where('published_at', '<=', now())
                ->each(function ($m) use (&$count) {
                    try {
                        $m->update(['status' => Status::Published]);
                        $count++;
                    } catch (ValidationException $e) {
                        $this->warn(class_basename($m)." #{$m->getKey()} blocked: ".implode(' ', $e->errors()['status'] ?? []));
                    }
                });
        }
        $this->info("Published {$count} item(s).");

        return self::SUCCESS;
    }
}
