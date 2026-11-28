<?php

use App\Http\Controllers\Site\ArticleController;
use App\Http\Controllers\Site\DirectoryController;
use App\Http\Controllers\Site\EventController;
use App\Http\Controllers\Site\EventSubmissionController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\ListController;
use App\Http\Controllers\Site\NeighbourhoodController;
use App\Http\Controllers\Site\NewsletterController;
use App\Http\Controllers\Site\OgImageController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PeopleController;
use App\Http\Controllers\Site\SearchController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\TagController;
use App\Http\Controllers\Site\WhatsOnController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// What's On
Route::get('whats-on', [WhatsOnController::class, 'hub'])->name('whatson.hub');
Route::get('whats-on/this-week', [WhatsOnController::class, 'week'])->name('whatson.week');
Route::get('whats-on/this-weekend', [WhatsOnController::class, 'weekend'])->name('whatson.weekend');
Route::get('whats-on/today', [WhatsOnController::class, 'today'])->name('whatson.today');
Route::get('events', [EventController::class, 'index'])->name('events.index');
Route::get('business-events', [EventController::class, 'business'])->name('business-events');
Route::get('events/submit', [EventSubmissionController::class, 'create'])->name('events.submit');
Route::post('events/submit', [EventSubmissionController::class, 'store'])->middleware('throttle:5,60')->name('events.submit.store');
Route::get('events/{slug}', [EventController::class, 'show'])->name('events.show');

// Neighbourhoods, directory, developments
Route::get('neighbourhoods', [NeighbourhoodController::class, 'index'])->name('neighbourhoods.index');
Route::get('neighbourhoods/{slug}', [NeighbourhoodController::class, 'show'])->name('neighbourhoods.show');
Route::get('directory', [DirectoryController::class, 'index'])->name('directory.index');
Route::get('directory/{category}', [DirectoryController::class, 'category'])->name('directory.category');
Route::get('directory/{category}/{slug}', [DirectoryController::class, 'show'])->name('directory.show');
Route::get('live/developments', [DirectoryController::class, 'developments'])->name('developments.index');
Route::get('live/developments/{slug}', [DirectoryController::class, 'development'])->name('developments.show');

// Hubs and articles
Route::get('first-time', [ArticleController::class, 'firstTime'])->name('first-time');
Route::get('first-time/print', [ArticleController::class, 'firstTimePrint'])->name('first-time.print');
Route::get('lists', [ListController::class, 'index'])->name('lists.index');
Route::get('lists/{slug}', [ListController::class, 'show'])->name('lists.show');
Route::get('people', [PeopleController::class, 'index'])->name('people.index');
Route::get('people/{slug}', [PeopleController::class, 'show'])->name('people.show');
Route::get('authors/{slug}', [PeopleController::class, 'author'])->name('authors.show');
Route::get('tags/{slug}', [TagController::class, 'show'])->name('tags.show');
Route::get('search', SearchController::class)->name('search');

foreach (['eat-drink' => 'eat-drink', 'day-trips' => 'day-trips', 'live' => 'live', 'culture' => 'culture'] as $prefix => $section) {
    Route::get($prefix, [ArticleController::class, 'hub'])->defaults('hub', $prefix)->name('hub.'.$prefix);
}
Route::get('{section}/{slug}', [ArticleController::class, 'show'])
    ->whereIn('section', ['whats-on', 'eat-drink', 'day-trips', 'first-time', 'live', 'culture', 'guides'])
    ->name('articles.show');

// Newsletter
Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:10,1')->name('newsletter.subscribe');
Route::get('newsletter/confirm/{token}/{list}', [NewsletterController::class, 'confirm'])->middleware('signed')->name('newsletter.confirm');
Route::get('newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribeForm'])->name('newsletter.unsubscribe');
Route::post('newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe.do');
Route::get('newsletter/{list}', [NewsletterController::class, 'list'])->whereIn('list', ['this-week', 'business-brief'])->name('newsletter.list');
Route::get('newsletter/{list}/{slug}', [NewsletterController::class, 'issue'])->whereIn('list', ['this-week', 'business-brief'])->name('newsletter.issue');

// SEO
Route::get('og-default.png', OgImageController::class)->name('og.default');
Route::get('sitemap.xml', [SeoController::class, 'index'])->name('sitemap.index');
Route::get('sitemap-{type}.xml', [SeoController::class, 'type'])->name('sitemap.type');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');

// Trust & legal pages (slug-driven)
Route::get('{slug}', [PageController::class, 'show'])
    ->whereIn('slug', ['about', 'editorial-standards', 'how-we-rank', 'sponsored-content-policy', 'corrections', 'privacy', 'contact', 'partner-with-us'])
    ->name('pages.show');
