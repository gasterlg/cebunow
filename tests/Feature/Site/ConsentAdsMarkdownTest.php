<?php

namespace Tests\Feature\Site;

use App\Enums\Section;
use App\Enums\Status;
use App\Models\Article;
use App\Models\Media;
use App\Support\Markdown;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\View\ComponentAttributeBag;
use Tests\TestCase;

class ConsentAdsMarkdownTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_consent_banner_or_scripts_when_nothing_is_configured(): void
    {
        $this->get('/')->assertOk()->assertDontSee('consent-banner', false)->assertDontSee('Cookie settings');
    }

    public function test_analytics_script_is_only_referenced_inside_the_consent_loader(): void
    {
        config(['site.analytics.script' => 'https://stats.example.com/js/script.js', 'site.analytics.domain' => 'example.com']);

        $html = $this->get('/')->assertOk()->assertSee('consent-banner', false)->getContent();
        $this->assertStringNotContainsString('<script src="https://stats.example.com', $html);
        $this->assertStringContainsString('"src":"https://stats.example.com/js/script.js"', $html);
        $this->assertStringContainsString('Cookie settings', $html);
    }

    public function test_ads_are_off_by_default_and_never_render_above_block_four(): void
    {
        $this->assertStringNotContainsString('data-ad-slot', view('components.site.ad', ['name' => 'x', 'afterBlock' => 6, 'attributes' => new ComponentAttributeBag])->render());

        config(['site.ads.enabled' => true]);
        $top = view('components.site.ad', ['name' => 'x', 'afterBlock' => 2, 'attributes' => new ComponentAttributeBag])->render();
        $ok = view('components.site.ad', ['name' => 'x', 'afterBlock' => 6, 'attributes' => new ComponentAttributeBag])->render();

        $this->assertStringNotContainsString('data-ad-slot', $top);
        $this->assertStringContainsString('data-ad-slot="x"', $ok);
        $this->assertStringContainsString('hidden', $ok); // hidden until consent
    }

    public function test_homepage_ad_comes_after_the_newsletter_strip(): void
    {
        config(['site.ads.enabled' => true]);
        $html = $this->get('/')->getContent();

        $this->assertGreaterThan(strpos($html, 'Every Thursday'), strpos($html, 'data-ad-slot="home-1"'));
    }

    public function test_markdown_media_syntax_renders_a_responsive_figure_with_credit(): void
    {
        $m = Media::create(['path' => 'a.jpg', 'alt' => 'A lechon', 'credit' => 'Photo: Luca', 'width' => 800, 'height' => 600,
            'variants' => [400 => 'a-400.webp', 800 => 'a-800.webp']]);

        $html = (string) Markdown::render("Intro\n\n![](media:{$m->id})\n\nOutro");

        $this->assertStringContainsString('<figure', $html);
        $this->assertStringContainsString('srcset=', $html);
        $this->assertStringContainsString('alt="A lechon"', $html);
        $this->assertStringContainsString('Photo: Luca', $html);
    }

    public function test_missing_media_is_dropped_and_unsafe_images_stay_blocked(): void
    {
        $html = (string) Markdown::render("![x](media:99999)\n\n![y](javascript:alert(1))\n\n<img src=x onerror=alert(1)>");

        $this->assertStringNotContainsString('media:', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }

    public function test_business_events_print_checklist_and_homepage_extra_blocks_respond(): void
    {
        foreach (['/business-events', '/first-time/print', '/events/submit', '/'] as $u) {
            $this->get($u)->assertOk();
        }
        Article::create(['title' => 'Moalboal', 'section' => Section::DayTrips, 'verdict' => 'yes-easily', 'human_verified' => true,
            'status' => Status::Published, 'published_at' => now()->subDay()]);
        $this->get('/')->assertSee('Doable in a day?')->assertSee('Moalboal')->assertSee('Find an English-speaking');
    }
}
