<?php

/**
 * Wrap staff-only [TO VERIFY] / "staff only" / "do not paste" notes in
 * <!-- STAFF: ... --> comments. Under the current Markdown renderer
 * (html_input = strip) those comments are removed from the public HTML
 * (page and source). The notes stay in the article body in the database.
 *
 * Idempotent: each slug is applied only if the current body SHA-256 matches
 * the expected original. Already-wrapped bodies (new hash) are reported as
 * already done. Anything else is skipped so Luca's later edits are not clobbered.
 *
 * Usage (local or production), as a tinker include so model saves log revisions:
 *   php artisan tinker --execute="include storage_path('app/wrap_staff_notes.php');"
 */

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/** @var array<string, string> original body SHA-256 (hex) */
const WRAP_STAFF_NOTES_ORIGINAL_HASHES = [
    'mactan-airport-to-the-city' => '12d2839630387896c1821e5c28eeac6152b77a4b927ed2f0d91f4587d0bdd50d',
    'sim-or-esim-in-cebu' => 'be9d7b816f5874db6690c647f7e1752d84797db507ee5e2856163da4338c7a42',
    'cost-of-living-in-cebu' => '7f107d1e455e34a85a59e94f6ff7caadea31c3d56b315262678dba1b482e4dbc',
    'pickleball-courts-in-cebu' => '4b38697081bca7e68fb1c3b59db53ec75b5c7f0a0a1fe4642a3fe57633a3e2bf',
    'hospitals-and-clinics-in-cebu' => '39113aff11b2d158b0b66db04b45d7f7066d3be8bea258e888ba9f09a7015b95',
    'getting-around-cebu' => '04d99ad7c75e435d4c6e004e70b26a4ec67e110a90a519538cb2e327f85b51d3',
    'day-trips-from-cebu-city' => '187fcac8cbfe3a7d43a4c167242f37b422a8c6c075b5bc62e6590f9b75ee7040',
    'five-things-worth-leaving-the-house-for-2026-12-04' => 'd9c22e2fc154d983d0e62cf8d9011d9f0d71e62dff6cfe3afbe58845ae727dc4',
];

/**
 * @param  array<string, string>  $store
 */
function wrap_staff_protect(string $body, array &$store): string
{
    return preg_replace_callback('/<!-- STAFF:.*?-->/s', function (array $m) use (&$store) {
        $key = "\x00WRAP".count($store)."\x00";
        $store[$key] = $m[0];

        return $key;
    }, $body) ?? $body;
}

function wrap_staff_comment(string $inner, bool $block = false): string
{
    $inner = str_replace('-->', '-- >', $inner);
    if ($block) {
        $inner = trim($inner, "\n");

        return "<!-- STAFF:\n".$inner."\n-->";
    }

    return '<!-- STAFF: '.$inner.' -->';
}

function wrap_staff_notes(string $body): string
{
    $protected = [];
    $body = wrap_staff_protect($body, $protected);

    // 1. Staff headings (## [TO VERIFY] / staff only / do not paste) through the
    //    next public Markdown heading or the end of the body. Does not run past a
    //    later ## / ### heading, so following public sections stay public.
    $body = preg_replace_callback(
        '/^#{1,3}[^\n]*(?:TO VERIFY|staff only|do not paste)[^\n]*(?:\n(?!#{1,3} ).*)*/im',
        function (array $m) {
            return wrap_staff_comment($m[0], true);
        },
        $body
    ) ?? $body;

    $body = wrap_staff_protect($body, $protected);

    // 2. A paragraph that is only a [TO VERIFY …] marker (optional bold). If it
    //    introduces a numbered or bulleted staff list, wrap the list with it.
    //    A following ordinary paragraph is left alone.
    // The $ after the marker means the rest of that line must be blank, so a
    // line that starts with [TO VERIFY] and then continues with public text is
    // left for the inline pass instead of being pulled into a block comment.
    $body = preg_replace_callback(
        '/^(?:\*\*)?\[TO VERIFY[^\]]*\](?:\*\*)?[ \t]*$(?:(?:\n[ \t]*)+(?:(?:\d+\.\s|[-*]\s).+(?:\n|$))+)?/m',
        function (array $m) {
            return wrap_staff_comment($m[0], true);
        },
        $body
    ) ?? $body;

    $body = wrap_staff_protect($body, $protected);

    // 3. Any remaining inline markers, including table cells and **[TO VERIFY]**.
    $body = preg_replace_callback(
        '/(?:\*\*)?\[TO VERIFY[^\]]*\](?:\*\*)?/',
        function (array $m) {
            return wrap_staff_comment($m[0], false);
        },
        $body
    ) ?? $body;

    return strtr($body, $protected);
}

// When this file is required from a test or a one-off, skip the apply loop.
if (defined('WRAP_STAFF_NOTES_FUNCTIONS_ONLY') && WRAP_STAFF_NOTES_FUNCTIONS_ONLY) {
    return;
}

$authUser = User::find(2);
if ($authUser) {
    Auth::login($authUser);
}

$applied = $already = $skipped = $missing = [];

foreach (WRAP_STAFF_NOTES_ORIGINAL_HASHES as $slug => $originalHash) {
    $article = Article::where('slug', $slug)->first();
    if (! $article) {
        $missing[] = $slug;
        echo "MISSING  {$slug}\n";
        continue;
    }

    $currentHash = hash('sha256', (string) $article->body);
    $wrapped = wrap_staff_notes((string) $article->body);
    $wrappedHash = hash('sha256', $wrapped);

    if ($currentHash === $wrappedHash) {
        $already[] = $slug;
        echo "ALREADY  {$slug} (id {$article->id}) — already wrapped\n";
        continue;
    }

    if ($currentHash !== $originalHash) {
        $skipped[] = $slug;
        echo "SKIPPED  {$slug} (id {$article->id}) — body hash {$currentHash} does not match the expected original {$originalHash}\n";
        continue;
    }

    $article->body = $wrapped;
    $article->save();
    $rev = method_exists($article, 'revisions') ? $article->revisions()->latest('id')->first() : null;
    $applied[] = $slug;
    echo "APPLIED  {$slug} (id {$article->id}) revision_id=".($rev->id ?? 'none')." user_id=".($rev->user_id ?? Auth::id() ?? 'none')."\n";
}

echo "\nDone. applied=".count($applied)." already=".count($already)." skipped=".count($skipped)." missing=".count($missing)." auth=". (Auth::id() ?? 'none') ."\n";
