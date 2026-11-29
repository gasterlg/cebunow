<?php

namespace Tests\Feature\Site;

use App\Enums\Section;
use App\Enums\Status;
use App\Models\Article;
use App\Models\Media;
use App\Support\Canonical;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SeoPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_exactly_one_h1(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html));
        $this->assertStringContainsString(config('site.tagline'), $html);
    }

    public function test_key_pages_each_have_exactly_one_h1(): void
    {
        $a = Article::create(['title' => 'Lechon', 'section' => Section::EatDrink, 'human_verified' => true, 'status' => Status::Published, 'published_at' => now()->subDay()]);

        foreach (['/', '/whats-on', '/events', '/eat-drink', '/neighbourhoods', '/people', '/directory', '/lists', '/first-time', '/newsletter', '/events/submit', $a->url()] as $u) {
            $this->assertSame(1, preg_match_all('/<h1[\s>]/', $this->get($u)->assertOk()->getContent()), "h1 count on {$u}");
        }
    }

    public function test_every_page_has_a_social_image_and_large_twitter_card(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertMatchesRegularExpression('#<meta property="og:image" content="https?://[^"]+/og-default\.png">#', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);
        $this->assertStringContainsString('og:image:width', $html);
    }

    public function test_default_og_image_is_a_1200x630_png(): void
    {
        $path = public_path('og-default.png');
        $this->assertFileExists($path);
        [$w, $h] = getimagesize($path);
        $this->assertSame([1200, 630], [$w, $h]);

        $res = $this->get('/og-default.png')->assertOk();
        $this->assertSame('image/png', $res->headers->get('Content-Type'));
        [$w, $h] = getimagesize($res->baseResponse->getFile()->getPathname());
        $this->assertSame([1200, 630], [$w, $h]);
    }

    public function test_content_hero_image_overrides_the_default(): void
    {
        $m = Media::create(['path' => 'media/x.jpg', 'alt' => 'x', 'credit' => 'c']);
        $a = Article::create(['title' => 'With hero', 'section' => Section::EatDrink, 'human_verified' => true, 'hero_image_id' => $m->id,
            'status' => Status::Published, 'published_at' => now()->subDay()]);

        $this->get($a->url())->assertSee('og:image" content="'.url('/storage/media/x.jpg'), false)->assertDontSee('og:image:width', false);
    }

    public function test_urls_are_built_from_app_url_outside_local_environments(): void
    {
        URL::forceRootUrl(null);
        Canonical::apply('production', 'https://whatsoncebu.example');

        $this->assertSame('https://whatsoncebu.example/events', route('events.index'));
        $this->assertSame('https://whatsoncebu.example/x', url('/x'));

        $html = $this->get('http://127.0.0.1:8000/events?page=2&utm=x')->getContent();
        $this->assertStringContainsString('<link rel="canonical" href="https://whatsoncebu.example/events">', $html);

        $this->get('/sitemap.xml')->assertSee('https://whatsoncebu.example/sitemap-articles.xml', false)->assertDontSee('127.0.0.1');
        $this->get('/robots.txt')->assertSee('Sitemap: https://whatsoncebu.example/sitemap.xml');

        URL::forceRootUrl(null);
        URL::forceScheme(null);
    }

    public function test_local_and_testing_keep_the_request_host(): void
    {
        URL::forceRootUrl(null);
        Canonical::apply('local', 'https://whatsoncebu.example');

        $this->assertStringNotContainsString('whatsoncebu.example', route('events.index'));
    }

    public function test_deploy_check_flags_local_app_url_in_production(): void
    {
        $this->assertNotEmpty(Canonical::problems('production', 'http://127.0.0.1:8000'));
        $this->assertNotEmpty(Canonical::problems('production', 'http://localhost'));
        $this->assertNotEmpty(Canonical::problems('production', 'http://example.com'));   // not https
        $this->assertSame([], Canonical::problems('production', 'https://whatsoncebu.example'));
        $this->assertSame([], Canonical::problems('local', 'http://localhost:8000'));
    }

    public function test_public_pages_do_not_load_the_admin_stylesheet(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('build/assets/site-', $html);
        $this->assertStringNotContainsString('build/assets/app-', $html);
        $this->assertStringNotContainsString('flux', strtolower($html));
    }

    public function test_built_public_css_stays_small(): void
    {
        $files = glob(public_path('build/assets/site-*.css'));
        $this->assertNotEmpty($files, 'run `npm run build` first');
        $this->assertLessThan(80 * 1024, filesize($files[0]), 'public CSS must stay under 80 KB (it is ~30 KB)');
    }
}
