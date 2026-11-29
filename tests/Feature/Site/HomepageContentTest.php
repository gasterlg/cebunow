<?php

namespace Tests\Feature\Site;

use App\Enums\ChecklistTrack;
use App\Enums\PickSetType;
use App\Enums\Section;
use App\Enums\Status;
use App\Models\Area;
use App\Models\Article;
use App\Models\Checklist;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Organization;
use App\Models\Person;
use App\Models\PickSet;
use App\Models\RankingList;
use App\Models\Venue;
use App\Support\Homepage\Builder;
use App\Support\Homepage\Sample;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Wednesday 25 Nov 2026, 10:00 in Cebu.
        $this->travelTo(CarbonImmutable::parse('2026-11-25 10:00', 'Asia/Manila'));
    }

    private function live(string $class, array $attrs)
    {
        return $class::create($attrs + ['human_verified' => true, 'last_checked_at' => now()->subDay(), 'status' => Status::Published, 'published_at' => now()->subHour()]);
    }

    private function event(string $title, string $manilaStart, array $extra = []): Event
    {
        return $this->live(Event::class, $extra + ['title' => $title, 'category' => 'concert',
            'start_at' => CarbonImmutable::parse($manilaStart, 'Asia/Manila')->utc(), 'venue_text' => 'Demo Hall']);
    }

    public function test_the_builder_returns_the_same_shape_as_the_sample(): void
    {
        $sample = Sample::all();
        $live = Builder::build();

        $this->assertSame(array_keys($sample), array_keys($live));
        foreach ($sample as $block => $keys) {
            $this->assertSame(array_keys($keys), array_keys($live[$block]), "block {$block}");
        }
    }

    public function test_an_empty_site_shows_empty_states_and_the_fixed_copy_but_no_placeholders(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('This week’s picks are on their way', $html);
        $this->assertStringContainsString('Nothing listed for today or tomorrow yet', $html);
        $this->assertStringContainsString('No developments listed yet', $html);
        $this->assertStringContainsString('Checklists for your first week are on the way.', $html);
        $this->assertStringContainsString('Cost of living', $html);
        $this->assertStringNotContainsString('Open a bank account', $html);
        $this->assertStringNotContainsString('Choose a district', $html);
        $this->assertStringNotContainsString('Airport to city', $html);
        $this->assertDoesNotMatchRegularExpression('/\[(Event title|Name|Project name|Pick \d title|price|x|d)\]/', $html);
    }

    public function test_the_published_weekly_picks_fill_the_hero_in_order(): void
    {
        $area = Area::create(['name' => 'Mactan', 'status' => Status::Published, 'published_at' => now()->subDay(), 'human_verified' => true, 'last_checked_at' => now()]);
        $events = collect(['Sinulog Preview', 'Sunday Market', 'Jazz Night', 'Lechon Fest', 'Gallery Walk'])
            ->map(fn ($t, $i) => $this->event($t, '2026-11-27 18:00', ['category' => $i ? 'market' : 'festival', 'area_id' => $area->id, 'price_min_php' => 500]));

        $set = PickSet::create(['type' => PickSetType::Week, 'week_start' => '2026-11-23', 'status' => Status::Draft, 'human_verified' => true, 'last_checked_at' => now()]);
        foreach ($events as $i => $e) {
            $set->items()->create(['item_type' => 'event', 'item_id' => $e->id, 'position' => $i, 'why_go' => "Why go {$i}"]);
        }
        $set->update(['status' => Status::Published, 'published_at' => now()->subHour()]);

        $hero = Builder::build()['hero'];

        $this->assertSame('Sinulog Preview', $hero['feature']['title']);
        $this->assertSame('Pick 1 · Festival', $hero['feature']['badge']);
        $this->assertSame('Mactan · Fri 6pm · ₱500', $hero['feature']['meta']);
        $this->assertSame('Why go 0', $hero['feature']['blurb']);
        $this->assertSame('Checked on 24 Nov', $hero['feature']['checked']);
        $this->assertSame(['Sunday Market', 'Jazz Night', 'Lechon Fest', 'Gallery Walk'], array_column($hero['picks'], 'title'));
        $this->assertSame($events[1]->url(), $hero['picks'][0]['url']);
    }

    public function test_without_picks_the_next_published_events_fill_the_hero_and_drafts_stay_hidden(): void
    {
        $this->event('Visible Gig', '2026-11-28 20:00');
        Event::create(['title' => 'Draft Gig', 'category' => 'concert', 'start_at' => now()->addDay()]);

        $this->get('/')->assertOk()->assertSee('Visible Gig')->assertDontSee('Draft Gig');
    }

    public function test_today_and_tomorrow_lists_what_is_still_to_come(): void
    {
        $this->event('Earlier Today', '2026-11-25 08:00');
        $this->event('Tonight', '2026-11-25 18:30');
        $this->event('Tomorrow Morning', '2026-11-26 09:00');
        $this->event('Next Week', '2026-12-02 09:00');

        $today = Builder::build()['hero']['today'];

        $this->assertSame(['Tonight', 'Tomorrow Morning'], array_column($today, 'title'));
        $this->assertSame(['18:30', 'Tmrw 09:00'], array_column($today, 'when'));
    }

    public function test_long_runs_show_as_on_now_after_dated_events_and_not_under_their_first_day(): void
    {
        $this->event('Christmas Village', '2026-10-24 10:00', ['end_at' => CarbonImmutable::parse('2027-01-06 22:00', 'Asia/Manila')->utc()]);
        $this->event('Tonight', '2026-11-25 19:00');

        $h = Builder::build();

        $this->assertSame(['19:00', 'On now'], array_column($h['hero']['today'], 'when'));
        $this->assertSame(['Tonight', 'Christmas Village'], array_column($h['hero']['today'], 'title'));
        $this->assertSame('Until 6 Jan', $h['hero']['picks'][0]['meta'] ?? null); // fallback picks: Tonight (feature), then the long run
        $this->assertSame(['Wed 7pm'], [$h['hero']['feature']['meta']]);
        $this->assertSame('Ongoing', $h['weekend']['items'][0]['day']);
        $this->assertStringContainsString('Until 6 Jan', $h['weekend']['items'][0]['meta']);
    }

    public function test_last_weeks_picks_and_finished_or_off_weekend_events_are_not_shown(): void
    {
        $old = $this->event('Old Pick', '2026-11-20 18:00');
        $past = $this->event('Monday Thing', '2026-11-23 18:00');
        $sat = $this->event('Saturday Thing', '2026-11-28 18:00');
        $nextMon = $this->event('Next Monday Thing', '2026-11-30 18:00');

        $mk = function (PickSetType $type, string $week, array $events) {
            $set = PickSet::create(['type' => $type, 'week_start' => $week, 'status' => Status::Draft, 'human_verified' => true, 'last_checked_at' => now()]);
            foreach ($events as $i => $e) {
                $set->items()->create(['item_type' => 'event', 'item_id' => $e->id, 'position' => $i]);
            }
            $set->update(['status' => Status::Published, 'published_at' => now()->subWeek()]);
        };
        $mk(PickSetType::Week, '2026-11-16', [$old]);
        $mk(PickSetType::Weekend, '2026-11-23', [$past, $sat, $nextMon]);

        $h = Builder::build();

        $this->assertNotSame('Old Pick', $h['hero']['feature']['title'] ?? null);   // last week's set is ignored
        $this->assertSame(['Saturday Thing', 'Recurring markets'], array_column($h['weekend']['items'], 'title'));
    }

    public function test_every_block_is_fed_by_published_content(): void
    {
        $area = Area::create(['name' => 'IT Park', 'city' => 'Cebu City', 'best_for' => ['remote workers'], 'featured_on_home' => true,
            'status' => Status::Published, 'published_at' => now()->subDay(), 'human_verified' => true, 'last_checked_at' => now()]);

        $this->live(Venue::class, ['name' => 'Kape Uno', 'category' => 'cafe', 'area_id' => $area->id, 'is_new_opening' => true, 'opened_on' => '2026-11-10']);
        $p = Person::create(['name' => 'Ana Reyes', 'role' => 'Founder']);
        $org = Organization::create(['name' => 'Reyes Foods']);
        $this->live(Interview::class, ['title' => 'Ana builds', 'person_id' => $p->id, 'organization_id' => $org->id, 'photo_release_signed' => true, 'pull_quote' => 'Start small.']);
        $this->live(RankingList::class, ['title' => 'Best lechon in Cebu', 'method' => 'tested', 'edition' => '2026']);
        $this->live(Article::class, ['title' => 'Moalboal', 'section' => Section::DayTrips, 'verdict' => 'yes-easily', 'travel_time' => '3 h each way', 'cost_per_person_php' => 2500, 'body' => 'x']);
        $this->live(Article::class, ['title' => 'Renting a condo, honestly', 'section' => Section::Living, 'is_pinned' => true, 'body' => 'x']);
        $this->live(Development::class, ['name' => 'Harbour Tower', 'area_id' => $area->id, 'dev_status' => 'rfo']);
        $this->event('Chamber Forum', '2026-12-04 08:00', ['audience' => 'business', 'category' => 'business', 'organizer_id' => $org->id]);
        $guide = $this->live(Article::class, ['title' => 'Airport guide', 'section' => Section::FirstTime, 'body' => 'x']);
        Checklist::create(['title' => 'Visiting', 'track' => ChecklistTrack::Visiting->value])
            ->steps()->create(['step_no' => 1, 'label' => 'Land at Mactan', 'summary' => 'Every option', 'article_id' => $guide->id]);

        $h = Builder::build();

        $this->assertSame('Kape Uno', $h['weekend']['openings'][0]['name']);
        $this->assertSame('IT Park · Opened 10 Nov', $h['weekend']['openings'][0]['meta']);
        $this->assertSame('“Start small.”', $h['builders']['feature']['quote']);
        $this->assertSame('Founder, Reyes Foods', $h['builders']['feature']['role']);
        $this->assertSame('Ranked, tested first-hand · 2026', $h['eat_trips']['lists'][0]['meta']);
        $this->assertSame(['3 h each way', '₱2,500 / person', 'Yes, easily', 'yes'],
            [$h['eat_trips']['trips'][0]['time'], $h['eat_trips']['trips'][0]['cost'], $h['eat_trips']['trips'][0]['verdict'], $h['eat_trips']['trips'][0]['kind']]);
        $this->assertSame(['Harbour Tower', 'Cebu City', 'Now'], [$h['developments']['rows'][0]['name'], $h['developments']['rows'][0]['area'], $h['developments']['rows'][0]['year']]);
        $this->assertSame('Renting a condo, honestly', $h['developments']['guides'][0]['title']);
        $this->assertSame(['DEC', '4', 'Chamber Forum', 'Reyes Foods · Demo Hall'], array_values(array_intersect_key($h['business_events']['items'][0], array_flip(['mon', 'day', 'title', 'meta']))));
        $this->assertSame(['label' => 'Land at Mactan', 'note' => 'Every option', 'url' => $guide->url()], $h['first_week']['tracks']['visit']['steps'][0]);
        $this->assertArrayNotHasKey('move', $h['first_week']['tracks']); // no moving-here steps → hide the track
        $this->assertSame("One step if you're visiting, in order.", $h['first_week']['sub']);
        $this->assertSame(['IT Park'], array_column($h['first_week']['areas'], 'name'));

        $this->get('/')->assertOk()->assertSee('Kape Uno')->assertSee('Start small.')->assertSee('Harbour Tower')->assertSee('Chamber Forum');
    }

    public function test_eat_and_trip_guides_come_from_published_articles_when_lists_are_missing(): void
    {
        $this->live(Article::class, ['title' => 'Lechon in Cebu: where to get it', 'section' => Section::EatDrink, 'dek' => 'A first-hand guide', 'body' => 'x']);
        $this->live(Article::class, ['title' => 'Day trips from Cebu City, with verdicts', 'section' => Section::DayTrips, 'body' => 'x']);

        $h = Builder::build();

        $this->assertSame('Lechon in Cebu: where to get it', $h['eat_trips']['lists'][0]['title']);
        $this->assertSame('A first-hand guide', $h['eat_trips']['lists'][0]['meta']);
        $this->assertSame('Day trips from Cebu City, with verdicts', $h['eat_trips']['trips'][0]['name']);
        $this->assertNull($h['eat_trips']['trips'][0]['verdict']);

        $this->get('/')->assertOk()
            ->assertSee('Lechon in Cebu: where to get it')
            ->assertSee('Day trips from Cebu City, with verdicts')
            ->assertDontSee('Our first ranked lists are being tested now')
            ->assertDontSee('Day-trip verdicts are on the way');
    }

    public function test_first_week_copy_uses_the_number_of_steps_shown(): void
    {
        $this->assertSame('Checklists for your first week are on the way.', Builder::build()['first_week']['sub']);
        $this->assertSame([], Builder::build()['first_week']['tracks']);
        $this->get('/')->assertOk()
            ->assertSee('Checklists for your first week are on the way.')
            ->assertDontSee('Six steps')
            ->assertDontSee('Open a bank account')
            ->assertDontSee('id="panel-visit"', false)
            ->assertDontSee('id="panel-move"', false);

        Checklist::create(['title' => 'Visiting', 'track' => ChecklistTrack::Visiting->value])
            ->steps()->create(['step_no' => 1, 'label' => 'Land at Mactan', 'summary' => 'Every option']);

        $this->assertSame("One step if you're visiting, in order.", Builder::build()['first_week']['sub']);
        $this->assertArrayHasKey('visit', Builder::build()['first_week']['tracks']);
        $this->assertArrayNotHasKey('move', Builder::build()['first_week']['tracks']);
        $this->get('/')->assertOk()
            ->assertSee('Land at Mactan')
            ->assertSee('id="panel-visit"', false)
            ->assertDontSee('id="panel-move"', false)
            ->assertDontSee('Moving here')
            ->assertDontSee("if you're moving here");

        Checklist::create(['title' => 'Moving here', 'track' => ChecklistTrack::MovingHere->value])
            ->steps()->create(['step_no' => 1, 'label' => 'Find a neighbourhood', 'summary' => 'Start with area']);
        Checklist::query()->where('track', ChecklistTrack::Visiting->value)->first()
            ->steps()->create(['step_no' => 2, 'label' => 'Buy a SIM', 'summary' => 'What to get']);

        $this->assertSame("Pick your track. Two steps if you're visiting, one step if you're moving here.", Builder::build()['first_week']['sub']);
        $this->get('/')->assertOk()
            ->assertSee('id="panel-visit"', false)
            ->assertSee('id="panel-move"', false)
            ->assertSee('Find a neighbourhood')
            ->assertSee('Buy a SIM');
    }

    public function test_directory_chips_only_include_categories_with_listings(): void
    {
        $this->assertSame([], Builder::build()['brief']['dir_categories']);
        $this->get('/')->assertOk()->assertDontSee('class="chip"', false);

        $this->live(Venue::class, ['name' => "Rico's Lechon", 'category' => 'restaurant']);
        $this->live(Venue::class, ['name' => 'Chong Hua Hospital', 'category' => 'clinic']);

        $h = Builder::build();
        $this->assertSame(['restaurant' => 'Restaurants', 'clinic' => 'Clinics'], $h['brief']['dir_categories']);
        $this->assertStringContainsString('restaurants and clinics', $h['brief']['dir_sub']);
        $this->get('/')->assertOk()->assertSee('Restaurants')->assertSee('Clinics')
            ->assertDontSee('>Doctors<', false)->assertDontSee('>Lawyers<', false);
    }
}
