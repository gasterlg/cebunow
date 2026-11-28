<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Tag;
use App\Models\Venue;

class TagController extends Controller
{
    public function show(string $slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        $items = collect();
        foreach (['articles', 'events', 'venues', 'interviews'] as $rel) {
            $class = ['articles' => Article::class, 'events' => Event::class,
                'venues' => Venue::class, 'interviews' => Interview::class][$rel];
            $items = $items->concat($class::visible()->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))->latest('published_at')->take(30)->get());
        }

        return view('site.tag', ['tag' => $tag, 'items' => $items->sortByDesc('published_at')->values()]);
    }
}
