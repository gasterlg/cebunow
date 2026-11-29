<?php

namespace Tests\Feature\Site;

use App\Enums\ChecklistTrack;
use App\Enums\Status;
use App\Models\Checklist;
use App\Models\Page;
use App\Models\Venue;
use App\Support\Homepage\Sample;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_homepage_block_is_rendered_in_the_handoff_order(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // Block markers in the order from design/DESIGN_HANDOFF.md.
        $order = ['class="utility-bar"', 'class="site-header"', 'id="hero-title"', 'id="newsletter"', 'aria-label="This weekend and new openings"',
            'aria-label="Builders of Cebu"', 'aria-label="First week and neighbourhoods"', 'aria-label="Eat and drink lists, and day trips"',
            'aria-label="New developments and living guides"', 'aria-label="Business brief and directory"', 'id="biz-title"', 'class="site-footer"'];

        $last = -1;
        foreach ($order as $marker) {
            $pos = strpos($html, $marker);
            $this->assertNotFalse($pos, "missing block: {$marker}");
            $this->assertGreaterThan($last, $pos, "out of order: {$marker}");
            $last = $pos;
        }
    }

    public function test_page_has_one_h1_and_the_main_landmark_and_skip_link(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html));
        $this->assertStringContainsString('<main id="main">', $html);
        $this->assertStringContainsString('href="#main"', $html);
    }

    public function test_both_first_week_tracks_are_in_the_html_so_it_works_without_js(): void
    {
        Checklist::create(['title' => 'Visiting', 'track' => ChecklistTrack::Visiting->value])
            ->steps()->create(['step_no' => 1, 'label' => 'Land at Mactan', 'summary' => 'Every option']);
        Checklist::create(['title' => 'Moving here', 'track' => ChecklistTrack::MovingHere->value])
            ->steps()->create(['step_no' => 1, 'label' => 'Find a neighbourhood', 'summary' => 'Start with area']);

        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('id="panel-visit"', $html);
        $this->assertStringContainsString('id="panel-move"', $html);
        $this->assertStringContainsString('role="tab"', $html);
        $this->assertStringContainsString('Land at Mactan', $html);
        $this->assertStringContainsString('Find a neighbourhood', $html);
        $this->assertStringNotContainsString('Open a bank account', $html);
    }

    public function test_the_newsletter_and_directory_forms_are_real(): void
    {
        Venue::create(['name' => "Rico's Lechon", 'category' => 'restaurant', 'human_verified' => true,
            'status' => Status::Published, 'published_at' => now()->subDay(), 'last_checked_at' => now()]);
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('action="'.route('newsletter.subscribe').'"', $html);
        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('name="consent"', $html);
        $this->assertMatchesRegularExpression('/<label[^>]+for="nl-email"/', $html);
        $this->assertMatchesRegularExpression('/<label[^>]+for="dir-q"/', $html);
    }

    public function test_header_search_cta_and_current_page_state(): void
    {
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('href="#newsletter"', $home);
        $this->assertStringContainsString('aria-label="Search"', $home);

        $events = $this->get('/whats-on')->getContent();
        $this->assertStringContainsString('href="'.route('newsletter.index').'" class="btn btn--primary"', $events);
        $this->assertMatchesRegularExpression('#<a href="[^"]*/whats-on"\s+aria-current="page"\s*>#', $events);
    }

    public function test_socials_and_partner_link_only_appear_when_they_exist(): void
    {
        $plain = $this->get('/')->getContent();
        $this->assertStringNotContainsString('aria-label="Follow us"', $plain);
        $this->assertStringNotContainsString('Partner with us', $plain);

        config(['site.socials.Facebook' => 'https://facebook.com/example']);
        Page::create(['title' => 'Partner with us', 'slug' => 'partner-with-us', 'human_verified' => true, 'status' => Status::Published, 'published_at' => now()->subDay()]);

        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('https://facebook.com/example', $html);
        $this->assertStringContainsString('Partner with us', $html);
    }

    public function test_footer_states_the_publisher_and_partner_labelling(): void
    {
        config(['site.entity' => 'Acme Media Inc.']);

        $this->get('/')->assertSee('An independent publication by Acme Media Inc.')->assertSee('Sponsored items are always labelled “Partner”.');
    }

    public function test_sample_content_keeps_the_shape_the_partials_depend_on(): void
    {
        $h = Sample::all();

        foreach (['hero', 'newsletter', 'weekend', 'builders', 'first_week', 'eat_trips', 'developments', 'brief', 'business_events'] as $block) {
            $this->assertArrayHasKey($block, $h);
        }
        $this->assertArrayHasKey('title', $h['hero']['feature']);
        $this->assertArrayHasKey('quote', $h['builders']['feature']);
        $this->assertCount(4, $h['hero']['picks']);          // 1 feature + 4 small = 5 picks
        $this->assertCount(6, $h['hero']['today']);
        $this->assertArrayHasKey('visit', $h['first_week']['tracks']);
        $this->assertArrayHasKey('move', $h['first_week']['tracks']);
        $this->assertCount(8, $h['first_week']['areas']);
        $this->assertContains($h['eat_trips']['trips'][0]['kind'], ['yes', 'tight', 'stay']);
    }

    public function test_the_sample_fixture_still_renders_through_the_partials(): void
    {
        $html = (string) $this->withViewErrors([])->view('site.home', ['h' => Sample::all()]);

        $this->assertStringContainsString('[Headline pick of the week]', $html);
        $this->assertStringContainsString('Checked on 25 Nov', $html);
        $this->assertStringContainsString('A pull quote from this week', $html);
    }

    public function test_stylesheets_use_tokens_not_raw_colours(): void
    {
        $tokens = file_get_contents(resource_path('css/tokens.css'));
        foreach (['--ink', '--sea', '--sea-dark', '--sea-tint', '--mango', '--mango-text', '--mango-tint', '--sand', '--line', '--muted',
            '--font-display', '--font-body', '--radius-card', '--radius-lg', '--radius-btn', '--maxw', '--gutter'] as $var) {
            $this->assertMatchesRegularExpression('/'.preg_quote($var, '/').'\s*:/', $tokens, "token {$var} missing");
        }
        $this->assertStringContainsString('#0B5C78', $tokens);

        foreach (['layout.css', 'homepage.css'] as $file) {
            $css = file_get_contents(resource_path('css/'.$file));
            preg_match_all('/#(?!fff\b|000\b)[0-9a-fA-F]{3,8}\b/', $css, $m);
            $this->assertSame([], $m[0], "{$file} contains raw hex colours; use var(--token)");
        }
    }

    public function test_homepage_templates_have_no_inline_colours(): void
    {
        foreach (glob(resource_path('views/site/home/*.blade.php')) as $f) {
            $this->assertDoesNotMatchRegularExpression('/style="[^"]*#[0-9a-fA-F]{3,6}/', file_get_contents($f), basename($f));
        }
    }
}
