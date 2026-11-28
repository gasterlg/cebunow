<?php

namespace App\Newsletter;

use App\Enums\NewsList;
use App\Enums\PickSetType;
use App\Enums\Status;
use App\Models\Article;
use App\Models\Interview;
use App\Models\NewsletterIssue;
use App\Models\PickSet;
use App\Models\Venue;
use App\Support\Card;
use App\Support\EventCalendar;
use App\Support\Manila;
use Carbon\CarbonImmutable;

/**
 * Drafts the next issue from published content (spec §16.9, plan §8).
 * It only assembles a DRAFT: an editor still edits, verifies and publishes it.
 */
class IssueBuilder
{
    public function draft(NewsList $list): NewsletterIssue
    {
        $number = (int) NewsletterIssue::where('list', $list->value)->max('issue_number') + 1;
        $sections = $list === NewsList::ThisWeek ? $this->thisWeek() : $this->businessBrief();

        return NewsletterIssue::create([
            'list' => $list,
            'issue_number' => $number,
            'slug' => $list->value.'-'.$number,
            'subject' => $this->subject($list, $number, $sections),
            'preheader' => $list === NewsList::ThisWeek ? 'The 5 best things to do in Cebu this weekend.' : 'Cebu business news in three minutes.',
            'sections' => $sections,
            'send_at' => $this->nextSendAt($list),
            'status' => Status::Draft,
            'editor_id' => auth()->id(),
        ]);
    }

    public function nextSendAt(NewsList $list, ?CarbonImmutable $from = null): CarbonImmutable
    {
        $now = ($from ?? CarbonImmutable::now())->timezone(Manila::tz());
        $isoDay = $list === NewsList::ThisWeek ? config('site.publish_day') : 1; // Thursday / Monday
        [$h, $m] = explode(':', config('site.publish_time'));

        $at = $now->startOfWeek()->addDays($isoDay - 1)->setTime((int) $h, (int) $m);
        if ($at->lte($now)) {
            $at = $at->addWeek();
        }

        return $at->utc();
    }

    /** @return list<array{heading:string,body:string}> */
    protected function thisWeek(): array
    {
        $picks = PickSet::currentFor(PickSetType::Week)?->load('items.item');
        $lines = [];
        foreach ($picks?->items ?? [] as $i => $it) {
            if (! $it->item) {
                continue;
            }
            $c = Card::from($it->item, $it->why_go);
            $lines[] = ($i + 1).". **[{$c['title']}]({$c['url']})**".($c['meta'] ? "  \n   {$c['meta']}" : '').($c['blurb'] ? "  \n   _{$c['blurb']}_" : '');
        }

        $openings = Venue::published()->where('is_new_opening', true)->latest('published_at')->take(3)->get()
            ->concat(Article::published()->where('is_new_opening', true)->latest('published_at')->take(3)->get())
            ->sortByDesc('published_at')->take(3)
            ->map(fn ($m) => '- **['.($m->name ?? $m->title).']('.$m->url().')**'.(($m->summary ?? $m->dek ?? null) ? ' — '.($m->summary ?? $m->dek) : ''));

        $interview = Interview::published()->with('person')->latest('published_at')->first();

        return [
            ['heading' => 'This week’s 5 picks', 'body' => $lines ? implode("\n\n", $lines) : '_Publish this week’s picks first._'],
            ['heading' => 'New openings', 'body' => $openings->isNotEmpty() ? $openings->implode("\n") : '_No new openings flagged._'],
            ['heading' => 'Builders of Cebu', 'body' => $interview
                ? "**[{$interview->title}]({$interview->url()})**  \n{$interview->person->name}".($interview->pull_quote ? " — “{$interview->pull_quote}”" : '')
                : '_No interview yet._'],
            ['heading' => 'One practical tip', 'body' => '_Write this week’s tip here._'],
        ];
    }

    /** @return list<array{heading:string,body:string}> */
    protected function businessBrief(): array
    {
        $since = now()->subDays(8);
        $items = Interview::published()->where('business_brief', true)->where('published_at', '>=', $since)->get()
            ->concat(Article::published()->where('business_brief', true)->where('published_at', '>=', $since)->get())
            ->sortByDesc('published_at')
            ->map(fn ($m) => '- **['.$m->title.']('.$m->url().')**');

        $events = EventCalendar::between(Manila::now(), Manila::now()->addDays(14), ['audience' => 'business'])->take(6)
            ->map(fn ($o) => '- **['.$o['event']->title.']('.$o['event']->url().')** — '.Manila::format($o['start'], 'D j M, g:ia').($o['event']->whereLabel() ? ' · '.$o['event']->whereLabel() : ''));

        $interview = Interview::published()->with('person')->latest('published_at')->first();

        return [
            ['heading' => 'Openings, expansions & appointments', 'body' => $items->isNotEmpty() ? $items->implode("\n") : '_Add this week’s items._'],
            ['heading' => 'Business events', 'body' => $events->isNotEmpty() ? $events->implode("\n") : '_No business events listed._'],
            ['heading' => 'Builders of Cebu', 'body' => $interview ? "**[{$interview->title}]({$interview->url()})**  \n{$interview->person->name}" : '_No interview yet._'],
            ['heading' => 'Number of the week', 'body' => '_One number, with its source and date._'],
        ];
    }

    protected function subject(NewsList $list, int $n, array $sections): string
    {
        return $list === NewsList::ThisWeek
            ? "This Week in Cebu #{$n}"
            : "Cebu Business Brief #{$n}";
    }
}
