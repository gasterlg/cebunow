<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\OgImage;

class OgImageController extends Controller
{
    public function __invoke()
    {
        return response()->file(OgImage::file(), [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
