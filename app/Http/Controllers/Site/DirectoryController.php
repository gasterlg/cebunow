<?php

namespace App\Http\Controllers\Site;

use App\Enums\VenueCategory;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Development;
use App\Models\Venue;
use Illuminate\Http\Request;

class DirectoryController extends Controller
{
    public function index(Request $r)
    {
        return $this->listing($r, null);
    }

    public function category(Request $r, string $category)
    {
        return $this->listing($r, VenueCategory::tryFrom($category) ?? abort(404));
    }

    protected function listing(Request $r, ?VenueCategory $cat)
    {
        $f = $r->validate(['q' => 'nullable|string|max:100', 'area' => 'nullable|integer', 'verified' => 'nullable|boolean']);

        $venues = Venue::visible()->with(['area', 'hero'])
            ->when($cat, fn ($q) => $q->where('category', $cat->value))
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$t.'%')->orWhere('summary', 'like', '%'.$t.'%')))
            ->when($f['area'] ?? null, fn ($q, $a) => $q->where('area_id', $a))
            ->when($f['verified'] ?? null, fn ($q) => $q->where('verified', true))
            ->orderBy('name')->paginate(24)->withQueryString();

        return view('site.directory.index', [
            'venues' => $venues, 'category' => $cat, 'filters' => $f,
            'categories' => VenueCategory::options(), 'areas' => Area::visible()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function show(string $category, string $slug)
    {
        $venue = Venue::visible()->with(['area', 'hero', 'tags', 'sponsor'])->where('slug', $slug)->firstOrFail();
        if ($venue->category->value !== $category) {
            return redirect()->to($venue->url(), 301);
        }

        return view('site.directory.show', ['venue' => $venue]);
    }

    public function developments()
    {
        return view('site.directory.developments', [
            'developments' => Development::visible()->with(['developer', 'area', 'hero'])->orderBy('turnover_year')->paginate(24),
        ]);
    }

    public function development(string $slug)
    {
        return view('site.directory.development', [
            'dev' => Development::visible()->with(['developer', 'area', 'hero'])->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
