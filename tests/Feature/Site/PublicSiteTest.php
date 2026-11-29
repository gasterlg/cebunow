<?php

namespace Tests\Feature\Site;

use App\Enums\Role;
use App\Enums\Section;
use App\Enums\Status;
use App\Models\Area;
use App\Models\Article;
use App\Models\Correction;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Person;
use App\Models\RankingList;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private function live(string $class, array $attrs)
    {
        return $class::create($attrs + ['human_verified' => true, 'last_checked_at' => now(), 'status' => Status::Published, 'published_at' => now()->subHour()]);
    }

    public function test_homepage_renders_empty(): void
    {
        $this->get('/')->assertOk()->assertSee(config('site.name'))->assertSee('Get the Thursday email');
    }

    public function test_homepage_never_shows_design_placeholder_text(): void
    {
        // Live content comes from App\Support\Homepage\Builder; [bracketed] Sample text must never leak.
        $this->get('/')->assertOk()
            ->assertSee('Five things worth')->assertDontSee('[Headline pick of the week]')->assertDontSee('[Event title]')
            ->assertSee('Today &amp; tomorrow', false)->assertSee('Builders of Cebu')->assertSee('New developments tracker');
    }

    public function test_drafts_are_hidden_from_the_public_but_visible_to_staff(): void
    {
        $a = Article::create(['title' => 'Secret draft', 'section' => Section::EatDrink, 'body' => 'x']);

        $this->get($a->url())->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => Role::Editor]))
            ->get($a->url())->assertOk()->assertSee('Preview');
    }

    public function test_article_page_renders_with_schema_and_sanitised_markdown(): void
    {
        $a = $this->live(Article::class, ['title' => 'Lechon ranked', 'section' => Section::EatDrink,
            'body' => "## Hello\n\n<script>alert(1)</script> [x](javascript:alert(1)) text"]);

        $res = $this->get($a->url())->assertOk()->assertSee('Lechon ranked');
        $res->assertSee('application/ld+json', false)->assertSee('BreadcrumbList', false);
        $res->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('javascript:alert', false);
    }

    public function test_article_redirects_to_its_canonical_section(): void
    {
        $a = $this->live(Article::class, ['title' => 'Moalboal', 'section' => Section::DayTrips]);

        $this->get('/eat-drink/'.$a->slug)->assertRedirect($a->url());
    }

    public function test_sponsored_content_is_labelled_partner(): void
    {
        $org = Organization::create(['name' => 'Acme Hotel']);
        $a = $this->live(Article::class, ['title' => 'Stay here', 'section' => Section::EatDrink, 'is_sponsored' => true,
            'sponsor_id' => $org->id, 'disclosure_text' => 'Paid partnership with Acme.']);

        $this->get($a->url())->assertSee('Partner')->assertSee('Paid partnership with Acme.');
    }

    public function test_events_calendar_expands_weekly_recurring_markets(): void
    {
        $this->live(Event::class, ['title' => 'Sat Market', 'category' => 'market', 'start_at' => now()->subWeek(), 'recurrence' => 'weekly:sat']);

        $res = $this->get('/events')->assertOk();
        $res->assertSee('Sat Market');
        $this->assertGreaterThanOrEqual(4, substr_count($res->getContent(), 'Sat Market'));
    }

    public function test_event_page_has_event_schema(): void
    {
        $e = $this->live(Event::class, ['title' => 'Night Run', 'category' => 'sports', 'start_at' => now()->addDays(3), 'is_free' => true]);

        $this->get($e->url())->assertOk()->assertSee('"@type":"Event"', false)->assertSee('Free');
    }

    public function test_directory_shows_verified_badge(): void
    {
        $v = $this->live(Venue::class, ['name' => 'Dr Smile', 'category' => 'dentist', 'verified' => true]);

        $this->get('/directory')->assertOk()->assertSee('Dr Smile');
        $this->get($v->url())->assertOk()->assertSee('Verified')->assertSee('"@type":"Dentist"', false);
    }

    public function test_interview_page_and_listing(): void
    {
        $p = Person::create(['name' => 'Maria Santos', 'role' => 'CEO']);
        $i = $this->live(Interview::class, ['title' => 'Maria builds Cebu', 'person_id' => $p->id, 'photo_release_signed' => true, 'pull_quote' => 'Cebu is home']);

        $this->get('/people')->assertOk()->assertSee('Maria builds Cebu');
        $this->get($i->url())->assertOk()->assertSee('Maria Santos')->assertSee('Cebu is home');
    }

    public function test_ranking_list_renders_criteria_and_itemlist_schema(): void
    {
        $l = $this->live(RankingList::class, ['title' => 'Best lechon', 'criteria' => 'We tasted 12.']);
        $l->entries()->create(['rank' => 1, 'label' => 'Rico’s']);

        $this->get($l->url())->assertOk()->assertSee('We tasted 12.')->assertSee('ItemList', false)->assertSee('never sold', false);
    }

    public function test_neighbourhood_pages(): void
    {
        $a = $this->live(Area::class, ['name' => 'IT Park', 'city' => 'Cebu City']);

        $this->get('/neighbourhoods')->assertOk()->assertSee('IT Park');
        $this->get($a->url())->assertOk()->assertSee('IT Park');
    }

    public function test_trust_pages_and_corrections_log(): void
    {
        $this->live(Page::class, ['title' => 'Corrections', 'body' => 'We fix errors.']);
        Correction::create(['subject_label' => 'Lechon list', 'body' => 'Wrong price fixed.', 'corrected_at' => now()]);

        $this->get('/corrections')->assertOk()->assertSee('We fix errors.')->assertSee('Wrong price fixed.');
        $this->get('/privacy')->assertNotFound(); // not created
    }

    public function test_search_only_finds_published_content(): void
    {
        $this->live(Article::class, ['title' => 'Lechon guide', 'section' => Section::EatDrink]);
        Article::create(['title' => 'Lechon secret draft']);

        $this->get('/search?q=lechon')->assertOk()->assertSee('Lechon guide')->assertDontSee('secret draft');
    }

    public function test_sitemaps_and_robots(): void
    {
        $a = $this->live(Article::class, ['title' => 'Mapped', 'section' => Section::EatDrink]);
        Article::create(['title' => 'Hidden']);

        $this->get('/sitemap.xml')->assertOk()->assertSee('sitemap-articles.xml');
        $this->get('/sitemap-articles.xml')->assertOk()->assertSee($a->url())->assertDontSee('hidden');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap:');
    }

    public function test_every_navigation_page_responds(): void
    {
        foreach (['/whats-on', '/whats-on/this-week', '/whats-on/this-weekend', '/whats-on/today', '/events', '/eat-drink', '/day-trips',
            '/live', '/live/developments', '/culture', '/first-time', '/neighbourhoods', '/people', '/lists', '/directory', '/newsletter',
            '/newsletter/this-week', '/newsletter/business-brief', '/search'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_author_pages_and_sitemap_only_include_authors_with_published_work(): void
    {
        $empty = Person::create(['name' => 'Demo Editor', 'is_author' => true, 'bio' => 'Placeholder author for demo content.']);
        $writer = Person::create(['name' => 'Kristine Dela Cruz', 'is_author' => true]);
        $interviewer = Person::create(['name' => 'Alex Writer', 'is_author' => true]);
        $subject = Person::create(['name' => 'Interview Subject']);
        $this->live(Article::class, ['title' => 'Cost of living in Cebu', 'section' => Section::Living, 'author_id' => $writer->id, 'body' => 'x']);
        $this->live(Interview::class, ['title' => 'A conversation', 'person_id' => $subject->id, 'author_id' => $interviewer->id, 'photo_release_signed' => true]);

        $this->get('/authors/'.$empty->slug)->assertNotFound();
        $this->get('/authors/'.$writer->slug)->assertOk()->assertSee('Cost of living in Cebu');
        $this->get('/authors/'.$interviewer->slug)->assertOk()->assertSee('A conversation');

        $xml = $this->get('/sitemap-authors.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString('/authors/'.$empty->slug, $xml);
        $this->assertStringContainsString('/authors/'.$writer->slug, $xml);
        $this->assertStringContainsString('/authors/'.$interviewer->slug, $xml);
    }
}
