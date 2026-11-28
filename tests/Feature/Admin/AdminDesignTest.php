<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Event;
use App\Models\Subscriber;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDesignTest extends TestCase
{
    use RefreshDatabase;

    private function as(Role $r): User
    {
        $u = User::factory()->create(['role' => $r, 'name' => 'Maria Santos']);
        $this->actingAs($u);

        return $u;
    }

    public function test_admin_pages_use_the_small_admin_stylesheet_not_flux(): void
    {
        $this->as(Role::Editor);
        $html = $this->get('/admin')->assertOk()->getContent();

        $this->assertStringContainsString('build/assets/admin-', $html);
        $this->assertDoesNotMatchRegularExpression('#build/assets/app-[^"]+\.css#', $html); // app.css bundles all of Flux
        $this->assertStringNotContainsString('build/assets/site-', $html);
        $this->assertStringNotContainsString('data-flux', $html);
    }

    public function test_admin_css_is_small_and_uses_tokens_only(): void
    {
        $files = glob(public_path('build/assets/admin-*.css'));
        $this->assertNotEmpty($files, 'run `npm run build` first');
        $this->assertLessThan(60 * 1024, filesize($files[0]));

        foreach (['admin-components.css', 'auth.css'] as $file) {
            preg_match_all('/#(?!fff\b|000\b)[0-9a-fA-F]{3,8}\b/', file_get_contents(resource_path('css/'.$file)), $m);
            $this->assertSame([], $m[0], "{$file} has raw hex colours; use var(--token)");
        }
    }

    public function test_sidebar_groups_navigation_by_role_and_marks_the_current_page(): void
    {
        $this->as(Role::Editor);
        $html = $this->get('/admin/r/articles')->assertOk()->getContent();

        foreach (['Overview', 'Workflow', 'Content'] as $label) {
            $this->assertStringContainsString('>'.$label.'<', $html);
        }
        $this->assertMatchesRegularExpression('#class="adm-link is-active"[^>]*>\s*<svg[^>]*class="adm-ico"#s', $html);
        $this->assertStringContainsString('Analytics', $html);
        $this->assertStringNotContainsString('>Admin</div>', str_replace('adm-brand__tag', '', preg_replace('#<span class="adm-brand__tag">Admin</span>#', '', $html)) ?: '');

        $this->as(Role::Writer);
        $writer = $this->get('/admin')->getContent();
        $this->assertStringNotContainsString('Analytics', $writer);
        $this->assertStringNotContainsString('Event submissions', $writer);
        $this->assertStringContainsString('Articles', $writer);
    }

    public function test_sidebar_shows_the_pending_submission_count_and_the_user(): void
    {
        Event::create(['title' => 'Cleanup', 'category' => 'community', 'start_at' => now()->addDay(), 'source' => 'submission']);
        $this->as(Role::Va);

        $this->get('/admin')->assertSee('<span class="adm-count">1</span>', false)->assertSee('Maria Santos')->assertSee('VA / Researcher');
    }

    public function test_dashboard_greets_by_first_name_and_shows_role_appropriate_tiles(): void
    {
        $s = Subscriber::create(['email' => 'a@example.com']);
        Subscription::create(['subscriber_id' => $s->id, 'list' => 'this-week', 'consented_at' => now(), 'confirmed_at' => now()]);

        $this->as(Role::Editor);
        $this->get('/admin')->assertOk()->assertSee('Maria.')->assertSee('Subscribers')->assertSee('Quick actions')->assertSee('Next newsletter');

        $this->as(Role::Writer);
        $this->get('/admin')->assertOk()->assertDontSee('Subscribers')->assertDontSee('Next newsletter')->assertSee('New article');
    }

    public function test_status_badges_have_a_modifier_per_state(): void
    {
        foreach (Status::cases() as $s) {
            $html = view('admin.status-badge', ['status' => $s])->render();
            $this->assertStringContainsString('a-badge--'.$s->value, $html);
        }
        $css = file_get_contents(resource_path('css/admin-components.css'));
        foreach (Status::cases() as $s) {
            $this->assertStringContainsString('.a-badge--'.$s->value, $css);
        }
    }

    public function test_workflow_buttons_use_plain_verbs(): void
    {
        $this->assertSame('Submit for review', Status::InReview->actionLabel(Status::Draft));
        $this->assertSame('Resubmit for review', Status::InReview->actionLabel(Status::ChangesRequested));
        $this->assertSame('Approve', Status::Approved->actionLabel(Status::InReview));
        $this->assertSame('Unpublish', Status::Approved->actionLabel(Status::Published));
        $this->assertSame('Publish now', Status::Published->actionLabel(Status::Approved));
        $this->assertSame('Schedule', Status::Scheduled->actionLabel(Status::Approved));
        foreach (Status::cases() as $to) {
            foreach (Status::cases() as $from) {
                $this->assertNotSame('', $to->actionLabel($from));
            }
        }
    }

    public function test_index_has_accessible_table_headers_and_a_helpful_empty_state(): void
    {
        $this->as(Role::Editor);
        $html = $this->get('/admin/r/articles')->assertOk()->getContent();

        $this->assertStringContainsString('<th scope="col"', $html);
        $this->assertStringContainsString('Nothing here yet.', $html);
        $this->assertStringContainsString('+ New article', $html);
    }

    public function test_login_page_has_the_branded_shell(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('class="auth-page"', $html);
        $this->assertStringContainsString('class="auth-card"', $html);
        $this->assertStringContainsString(config('site.name'), $html);
        $this->assertStringContainsString('Back to the site', $html);
    }
}
