<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\RankingList;

class ListController extends Controller
{
    public function index()
    {
        return view('site.lists.index', ['lists' => RankingList::visible()->with('hero')->latest('published_at')->paginate(18)]);
    }

    public function show(string $slug)
    {
        $list = RankingList::visible()->with(['hero', 'entries.item', 'entries.photo', 'author'])->where('slug', $slug)->firstOrFail();

        return view('site.lists.show', ['list' => $list]);
    }
}
