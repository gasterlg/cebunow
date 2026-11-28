<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Article;
use App\Models\Event;
use App\Models\Venue;

class NeighbourhoodController extends Controller
{
    public function index()
    {
        return view('site.neighbourhoods.index', [
            'areas' => Area::visible()->with('hero')->orderBy('sort_order')->get()->groupBy('city'),
        ]);
    }

    public function show(string $slug)
    {
        $area = Area::visible()->with(['hero', 'parent', 'children'])->where('slug', $slug)->firstOrFail();

        return view('site.neighbourhoods.show', [
            'area' => $area,
            'venues' => Venue::visible()->where('area_id', $area->id)->with('hero')->latest('published_at')->take(6)->get(),
            'events' => Event::visible()->where('area_id', $area->id)->upcoming()->orderBy('start_at')->take(4)->get(),
            'articles' => Article::visible()->whereHas('areas', fn ($q) => $q->where('areas.id', $area->id))->with('hero')->latest('published_at')->take(6)->get(),
        ]);
    }
}
