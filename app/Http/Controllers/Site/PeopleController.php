<?php

namespace App\Http\Controllers\Site;

use App\Enums\InterviewSeries;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Interview;
use App\Models\Person;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function index(Request $r)
    {
        $series = InterviewSeries::tryFrom((string) $r->query('series'));
        $q = Interview::visible()->with(['person', 'organization', 'portrait'])
            ->when($series, fn ($q) => $q->where('series', $series->value))->latest('published_at');

        return view('site.people.index', [
            'interviews' => $q->paginate(18)->withQueryString(), 'series' => $series, 'allSeries' => InterviewSeries::cases(),
        ]);
    }

    public function show(string $slug)
    {
        $interview = Interview::visible()->with(['person.photo', 'organization', 'portrait', 'hero', 'author', 'tags', 'sponsor'])
            ->where('slug', $slug)->firstOrFail();

        return view('site.people.show', [
            'interview' => $interview,
            'more' => Interview::visible()->where('id', '!=', $interview->id)->with(['person', 'portrait'])->latest('published_at')->take(3)->get(),
        ]);
    }

    public function author(string $slug)
    {
        $person = Person::where('slug', $slug)->where('is_author', true)->with('photo')->firstOrFail();

        return view('site.people.author', [
            'person' => $person,
            'articles' => Article::visible()->where('author_id', $person->id)->with('hero')->latest('published_at')->take(30)->get(),
            'interviews' => Interview::visible()->where('author_id', $person->id)->with(['person', 'portrait'])->latest('published_at')->take(30)->get(),
        ]);
    }
}
