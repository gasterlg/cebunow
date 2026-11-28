<?php

namespace App\Http\Controllers\Site;

use App\Enums\ChecklistTrack;
use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Checklist;
use App\Models\RankingList;

class ArticleController extends Controller
{
    /** @var array<string, list<Section>> */
    protected const HUBS = [
        'eat-drink' => [Section::EatDrink],
        'day-trips' => [Section::DayTrips],
        'live' => [Section::Living, Section::MoneyWork, Section::Property],
        'culture' => [Section::Culture],
    ];

    public function hub(string $hub)
    {
        abort_unless(isset(self::HUBS[$hub]), 404);
        $sections = collect(self::HUBS[$hub]);

        $articles = Article::visible()->whereIn('section', $sections->map->value)
            ->with('hero')->latest('published_at')->paginate(18);

        return view('site.articles.hub', [
            'hub' => $hub,
            'title' => $hub === 'live' ? 'Live Here' : $sections->first()->label(),
            'sections' => $sections,
            'articles' => $articles,
            'lists' => $hub === 'eat-drink' ? RankingList::visible()->latest('published_at')->take(6)->get() : collect(),
        ]);
    }

    public function show(string $section, string $slug)
    {
        $article = Article::visible()->with(['hero', 'author.photo', 'venue', 'tags', 'areas', 'sponsor'])
            ->where('slug', $slug)->firstOrFail();

        // Canonical section prefix: redirect if someone used the wrong one.
        $prefix = $article->section?->urlPrefix() ?? 'live';
        if ($prefix !== $section) {
            return redirect()->to($article->url(), 301);
        }

        $related = Article::visible()->where('id', '!=', $article->id)
            ->where('section', $article->section?->value)->latest('published_at')->take(3)->get();

        return view('site.articles.show', ['article' => $article, 'related' => $related]);
    }

    public function firstTime()
    {
        $lists = Checklist::with('steps.article')->get()->keyBy(fn ($c) => $c->track->value);

        return view('site.articles.first-time', [
            'checklists' => $lists, 'tracks' => ChecklistTrack::cases(),
            'articles' => Article::visible()->where('section', Section::FirstTime->value)->latest('published_at')->get(),
        ]);
    }

    /** Print-friendly first-week checklist: "Save as PDF" from the browser (no PDF library needed). */
    public function firstTimePrint()
    {
        return view('site.articles.first-time-print', [
            'checklists' => Checklist::with('steps.article')->get()->keyBy(fn ($c) => $c->track->value),
            'tracks' => ChecklistTrack::cases(),
        ]);
    }
}
