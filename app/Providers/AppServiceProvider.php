<?php

namespace App\Providers;

use App\Models\Area;
use App\Models\Article;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\NewsletterIssue;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Person;
use App\Models\PickSet;
use App\Models\RankingList;
use App\Models\User;
use App\Models\Venue;
use App\Newsletter\LogProvider;
use App\Newsletter\Provider;
use App\Support\Canonical;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(Provider::class, fn () => match (config('newsletter.driver')) {
            default => new LogProvider,
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        Canonical::apply(app()->environment(), config('app.url'));

        Relation::enforceMorphMap([
            'event' => Event::class,
            'article' => Article::class,
            'venue' => Venue::class,
            'interview' => Interview::class,
            'development' => Development::class,
            'organization' => Organization::class,
            'person' => Person::class,
            'area' => Area::class,
            'ranking_list' => RankingList::class,
            'page' => Page::class,
            'pick_set' => PickSet::class,
            'newsletter_issue' => NewsletterIssue::class,
            'user' => User::class,
        ]);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
