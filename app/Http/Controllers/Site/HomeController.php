<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Homepage\Builder;

class HomeController extends Controller
{
    public function __invoke()
    {
        // Same shape as App\Support\Homepage\Sample (the design fixture), built from published content.
        return view('site.home', ['h' => Builder::build()]);
    }
}
