<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Enums\Status;
use App\Livewire\Admin\ResourceForm;
use App\Livewire\Admin\ResourceIndex;
use App\Models\Article;
use App\Models\Event;
use App\Models\PickSet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function as(Role $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user);

        return $user;
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_staff_see_the_dashboard(): void
    {
        $this->as(Role::Editor);
        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_roles_only_reach_their_resources(): void
    {
        $this->as(Role::Writer);
        $this->get('/admin/r/articles')->assertOk();
        $this->get('/admin/r/events')->assertNotFound();
        $this->get('/admin/r/users')->assertNotFound();

        $this->as(Role::Va);
        $this->get('/admin/r/events')->assertOk();
        $this->get('/admin/r/articles')->assertNotFound();

        $this->as(Role::Editor);
        $this->get('/admin/r/users')->assertNotFound();

        $this->as(Role::Admin);
        $this->get('/admin/r/users')->assertOk();
    }

    public function test_writer_creates_a_draft_article(): void
    {
        $this->as(Role::Writer);

        Livewire::test(ResourceForm::class, ['resource' => 'articles'])
            ->set('data.title', 'Moalboal sardines')
            ->set('data.kind', 'guide')
            ->set('data.cadence', 'evergreen')
            ->set('data.body', 'Sardine run guide.')
            ->call('save')
            ->assertHasNoErrors();

        $a = Article::firstWhere('title', 'Moalboal sardines');
        $this->assertNotNull($a);
        $this->assertSame(Status::Draft, $a->status);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->as(Role::Writer);

        Livewire::test(ResourceForm::class, ['resource' => 'articles'])
            ->set('data.title', '')
            ->call('save')
            ->assertHasErrors(['data.title']);
    }

    public function test_writers_submit_for_review_but_cannot_approve(): void
    {
        $this->as(Role::Writer);
        $a = Article::create(['title' => 'Draft', 'human_verified' => true]);

        Livewire::test(ResourceForm::class, ['resource' => 'articles', 'id' => $a->id])
            ->call('moveTo', 'in_review')->assertHasNoErrors();
        $this->assertSame(Status::InReview, $a->fresh()->status);

        Livewire::test(ResourceForm::class, ['resource' => 'articles', 'id' => $a->id])
            ->call('moveTo', 'approved')->assertForbidden();
    }

    public function test_editor_publishes_and_sees_why_a_blocked_item_cannot(): void
    {
        $this->as(Role::Editor);
        $a = Article::create(['title' => 'Unchecked', 'status' => Status::Approved]);

        Livewire::test(ResourceForm::class, ['resource' => 'articles', 'id' => $a->id])
            ->call('moveTo', 'published')
            ->assertHasErrors('status');
        $this->assertSame(Status::Approved, $a->fresh()->status);

        Livewire::test(ResourceForm::class, ['resource' => 'articles', 'id' => $a->id])
            ->set('data.human_verified', true)
            ->call('moveTo', 'published')
            ->assertHasNoErrors();
        $this->assertSame(Status::Published, $a->fresh()->status);
    }

    public function test_contributors_cannot_edit_live_content(): void
    {
        $a = Article::create(['title' => 'Live', 'human_verified' => true, 'status' => Status::Published]);
        $this->as(Role::Writer);

        Livewire::test(ResourceForm::class, ['resource' => 'articles', 'id' => $a->id])
            ->call('save')->assertForbidden();
    }

    public function test_pick_set_keeps_order_and_defaults_go_live_to_thursday_0700_manila(): void
    {
        $this->as(Role::Va);
        $e1 = Event::create(['title' => 'One', 'category' => 'food', 'start_at' => now()->addDay()]);
        $e2 = Event::create(['title' => 'Two', 'category' => 'food', 'start_at' => now()->addDay()]);

        Livewire::test(ResourceForm::class, ['resource' => 'pick-sets'])
            ->set('data.type', 'week')
            ->set('data.week_start', '2026-11-25')
            ->set('data.items', [
                ['item' => 'event:'.$e2->id, 'why_go' => 'Second pick'],
                ['item' => 'event:'.$e1->id, 'why_go' => 'First pick'],
            ])
            ->call('save')
            ->assertHasNoErrors();

        $set = PickSet::first();
        $this->assertSame([$e2->id, $e1->id], $set->items->pluck('item_id')->all());
        $this->assertSame('Thu 07:00', $set->publish_at->timezone('Asia/Manila')->format('D H:i'));
        $this->assertSame('2026-11-26', $set->publish_at->timezone('Asia/Manila')->toDateString());
    }

    public function test_index_search(): void
    {
        Article::create(['title' => 'Lechon ranked']);
        Article::create(['title' => 'Moalboal guide']);
        $this->as(Role::Editor);

        Livewire::test(ResourceIndex::class, ['resource' => 'articles'])
            ->set('search', 'lechon')
            ->assertSee('Lechon ranked')->assertDontSee('Moalboal guide');
    }
}
