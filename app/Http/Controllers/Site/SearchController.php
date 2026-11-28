<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Article;
use App\Models\Event;
use App\Models\Interview;
use App\Models\RankingList;
use App\Models\Venue;
use Illuminate\Http\Request;

/** v1 basic search: LIKE across published content only (drafts, submissions and internal fields are never indexed). */
class SearchController extends Controller
{
    public function __invoke(Request $r)
    {
        $f = $r->validate(['q' => 'nullable|string|max:100', 'type' => 'nullable|in:article,event,venue,area,interview,list', 'area' => 'nullable|integer']);
        $term = trim($f['q'] ?? '');
        $type = $f['type'] ?? null;
        $results = collect();

        if (mb_strlen($term) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
            $areaId = $f['area'] ?? null;
            $scope = fn ($q, array $cols, bool $hasArea = false) => $q
                ->where(fn ($q) => collect($cols)->each(fn ($c) => $q->orWhere($c, 'like', $like)))
                ->when($hasArea && $areaId, fn ($q) => $q->where('area_id', $areaId));

            $sets = [
                'article' => fn () => $scope(Article::published()->with('hero'), ['title', 'dek', 'body'])->take(20)->get(),
                'event' => fn () => $scope(Event::published()->upcoming()->with(['hero', 'area']), ['title', 'description', 'venue_text'], true)->take(20)->get(),
                'venue' => fn () => $scope(Venue::published()->with(['hero', 'area']), ['name', 'summary', 'address'], true)->take(20)->get(),
                'area' => fn () => $scope(Area::published()->with('hero'), ['name', 'one_liner', 'intro'])->take(10)->get(),
                'interview' => fn () => $scope(Interview::published()->with(['person', 'portrait']), ['title', 'pull_quote', 'body'])->take(20)->get(),
                'list' => fn () => $scope(RankingList::published()->with('hero'), ['title', 'intro'])->take(10)->get(),
            ];
            foreach ($sets as $k => $fn) {
                if (! $type || $type === $k) {
                    $results = $results->concat($fn());
                }
            }
        }

        return view('site.search', [
            'results' => $results, 'term' => $term, 'type' => $type, 'filters' => $f,
            'areas' => Area::published()->orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
