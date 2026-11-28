<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * First-party, aggregate page counts: one counter per path per day.
 * No cookies, no IP address, no user agent stored; honours Do-Not-Track / Global Privacy Control.
 */
class TrackPageView
{
    protected const SKIP = ['robots.txt', 'sitemap*', 'newsletter/confirm/*', 'newsletter/unsubscribe/*', 'search', 'up'];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || $request->ajax() || auth()->check()) {
            return;
        }
        if ($request->header('DNT') === '1' || $request->header('Sec-GPC') === '1' || $request->is(...self::SKIP)) {
            return;
        }
        if (preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|curl|wget|python-requests|headless/i', (string) $request->userAgent())) {
            return;
        }

        $path = '/'.ltrim($request->path(), '/');
        try {
            DB::table('page_views')->upsert(
                [['day' => now(config('site.timezone'))->toDateString(), 'path' => mb_substr($path, 0, 255), 'views' => 1]],
                ['day', 'path'],
                ['views' => DB::raw('views + 1')],
            );
        } catch (\Throwable $e) {
            report($e); // never break a page for analytics
        }
    }
}
