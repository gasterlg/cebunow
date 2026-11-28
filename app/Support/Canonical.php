<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;

/**
 * In staging/production every absolute URL we emit (canonical links, sitemaps, JSON-LD, newsletter links)
 * is built from APP_URL, never from whatever Host header or proxy address reached the server.
 * Local/testing keep using the request host so dev servers on any port keep working.
 */
class Canonical
{
    public static function apply(string $environment, ?string $appUrl): void
    {
        if (in_array($environment, ['local', 'testing'], true) || ! $appUrl) {
            return;
        }
        URL::forceRootUrl($appUrl);
        if ($scheme = parse_url($appUrl, PHP_URL_SCHEME)) {
            URL::forceScheme($scheme);
        }
    }

    /** @return list<string> problems with the configured APP_URL for this environment */
    public static function problems(string $environment, ?string $appUrl): array
    {
        if (in_array($environment, ['local', 'testing'], true)) {
            return [];
        }
        $p = [];
        $host = (string) parse_url((string) $appUrl, PHP_URL_HOST);
        if (! $appUrl || in_array($host, ['localhost', '127.0.0.1', '::1', ''], true) || str_ends_with($host, '.test')) {
            $p[] = "APP_URL is “{$appUrl}” — canonical links, sitemaps and emails would point at a local address. Set it to the public https:// URL.";
        } elseif (parse_url($appUrl, PHP_URL_SCHEME) !== 'https' && $environment === 'production') {
            $p[] = "APP_URL “{$appUrl}” is not https.";
        }

        return $p;
    }
}
