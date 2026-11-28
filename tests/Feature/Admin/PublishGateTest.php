<?php

namespace Tests\Feature\Admin;

use App\Enums\Status;
use App\Models\Article;
use App\Models\Development;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Media;
use App\Models\Organization;
use App\Models\Person;
use App\Models\RankingList;
use App\Support\PublishBlocked;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublishGateTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $attrs = []): Article
    {
        return Article::create(array_merge(['title' => 'Best lechon', 'body' => 'Words here.'], $attrs));
    }

    public function test_unverified_content_cannot_go_live(): void
    {
        $a = $this->article();

        $this->expectException(PublishBlocked::class);
        try {
            $a->update(['status' => Status::Published]);
        } finally {
            $this->assertSame(Status::Draft, $a->fresh()->status);
        }
    }

    public function test_verified_content_publishes_and_gets_a_date(): void
    {
        $a = $this->article(['human_verified' => true]);
        $a->update(['status' => Status::Published]);

        $this->assertSame(Status::Published, $a->fresh()->status);
        $this->assertNotNull($a->fresh()->published_at);
    }

    public function test_sponsored_content_needs_sponsor_and_disclosure(): void
    {
        $a = $this->article(['human_verified' => true, 'is_sponsored' => true]);

        try {
            $a->update(['status' => Status::Published]);
            $this->fail('Should have been blocked');
        } catch (PublishBlocked) {
        }

        $sponsor = Organization::create(['name' => 'Acme Hotel']);
        $a->update(['sponsor_id' => $sponsor->id, 'disclosure_text' => 'Sponsored by Acme.', 'status' => Status::Published]);

        $this->assertSame(Status::Published, $a->fresh()->status);
    }

    public function test_hero_image_needs_credit_and_alt(): void
    {
        $img = Media::create(['path' => 'x.jpg']);
        $a = $this->article(['human_verified' => true, 'hero_image_id' => $img->id]);

        try {
            $a->update(['status' => Status::Published]);
            $this->fail('Should have been blocked');
        } catch (PublishBlocked) {
        }

        $img->update(['credit' => 'Photo: Luca', 'alt' => 'A lechon on a table']);
        $a->refresh()->update(['status' => Status::Published]);

        $this->assertSame(Status::Published, $a->fresh()->status);
    }

    public function test_events_need_a_last_checked_date(): void
    {
        $e = Event::create(['title' => 'Night market', 'category' => 'market', 'start_at' => now()->addDay(), 'human_verified' => true]);

        try {
            $e->update(['status' => Status::Published]);
            $this->fail('Should have been blocked');
        } catch (PublishBlocked) {
        }

        $e->update(['last_checked_at' => now(), 'status' => Status::Published]);
        $this->assertSame(Status::Published, $e->fresh()->status);
    }

    public function test_ranking_lists_can_never_be_sponsored(): void
    {
        $sponsor = Organization::create(['name' => 'Acme']);

        $this->expectException(PublishBlocked::class);
        RankingList::create([
            'title' => 'Best coffee', 'is_sponsored' => true, 'sponsor_id' => $sponsor->id,
            'disclosure_text' => 'x', 'human_verified' => true, 'last_checked_at' => now(), 'status' => Status::Draft,
        ]);
    }

    public function test_interviews_need_a_signed_photo_release(): void
    {
        $p = Person::create(['name' => 'Maria Santos']);
        $i = Interview::create(['title' => 'Maria builds', 'person_id' => $p->id, 'human_verified' => true]);

        try {
            $i->update(['status' => Status::Published]);
            $this->fail('Should have been blocked');
        } catch (PublishBlocked) {
        }

        $i->update(['photo_release_signed' => true, 'status' => Status::Published]);
        $this->assertSame(Status::Published, $i->fresh()->status);
    }

    public function test_development_prices_need_a_dated_source(): void
    {
        $d = Development::create([
            'name' => 'Tower One', 'human_verified' => true, 'last_checked_at' => now(), 'price_min_php' => 5_000_000,
        ]);

        try {
            $d->update(['status' => Status::Published]);
            $this->fail('Should have been blocked');
        } catch (PublishBlocked) {
        }

        $d->update(['price_as_of' => '2026-11-01', 'price_source_url' => 'https://example.com/p', 'status' => Status::Published]);
        $this->assertSame(Status::Published, $d->fresh()->status);
    }

    public function test_slugs_are_unique(): void
    {
        $this->assertSame('best-lechon', $this->article()->slug);
        $this->assertSame('best-lechon-2', $this->article()->slug);
    }

    public function test_changes_are_recorded_as_revisions(): void
    {
        $a = $this->article();
        $a->update(['title' => 'Best lechon in Cebu']);

        $this->assertSame(1, $a->revisions()->count());
        $this->assertArrayHasKey('title', $a->revisions()->first()->changes);
    }
}
