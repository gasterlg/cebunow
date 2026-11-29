<?php

namespace Tests\Feature\Site;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmamiAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_umami_script_is_absent_by_default(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('data-website-id', false)
            ->assertDontSee('stats.cebunow.com/script.js', false);
    }

    public function test_umami_script_is_absent_when_configured_outside_production(): void
    {
        config([
            'site.umami.website_id' => '11111111-1111-4111-8111-111111111111',
            'site.umami.script_url' => 'https://stats.cebunow.com/script.js',
        ]);

        $this->get('/')->assertOk()
            ->assertDontSee('data-website-id="11111111-1111-4111-8111-111111111111"', false)
            ->assertDontSee('stats.cebunow.com/script.js', false);
    }

    public function test_umami_script_is_rendered_on_public_pages_in_production(): void
    {
        $this->app['env'] = 'production';
        config([
            'site.umami.website_id' => '11111111-1111-4111-8111-111111111111',
            'site.umami.script_url' => 'https://stats.cebunow.com/script.js',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('<script defer src="https://stats.cebunow.com/script.js" data-website-id="11111111-1111-4111-8111-111111111111" data-domains="cebunow.com,www.cebunow.com"></script>', false);
    }

    public function test_umami_script_is_not_rendered_on_admin_pages(): void
    {
        $this->app['env'] = 'production';
        config([
            'site.umami.website_id' => '11111111-1111-4111-8111-111111111111',
            'site.umami.script_url' => 'https://stats.cebunow.com/script.js',
        ]);

        $this->actingAs(User::factory()->create(['role' => Role::Editor]))
            ->get('/admin')->assertOk()
            ->assertDontSee('stats.cebunow.com/script.js', false)
            ->assertDontSee('data-website-id', false);
    }
}
