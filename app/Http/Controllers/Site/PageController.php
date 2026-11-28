<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Correction;
use App\Models\Page;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::visible()->where('slug', $slug)->firstOrFail();

        return view('site.page', [
            'page' => $page,
            'corrections' => $slug === 'corrections' ? Correction::where('is_public', true)->latest('corrected_at')->get() : collect(),
        ]);
    }
}
