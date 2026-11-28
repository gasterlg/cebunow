<?php

namespace Tests\Feature\Admin;

use App\Enums\PickSetType;
use App\Enums\Status;
use App\Models\Article;
use App\Models\PickSet;
use App\Support\HomepageStatus;
use App\Support\PublishBlocked;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchedulingTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduled_content_goes_live_when_due(): void
    {
        $due = Article::create(['title' => 'Due', 'human_verified' => true, 'status' => Status::Scheduled, 'published_at' => now()->subMinute()]);
        $later = Article::create(['title' => 'Later', 'human_verified' => true, 'status' => Status::Scheduled, 'published_at' => now()->addHour()]);

        $this->artisan('content:publish-scheduled')->assertSuccessful();

        $this->assertSame(Status::Published, $due->fresh()->status);
        $this->assertSame(Status::Scheduled, $later->fresh()->status);
    }

    public function test_cannot_schedule_without_a_time(): void
    {
        $this->expectException(PublishBlocked::class);
        Article::create(['title' => 'x', 'human_verified' => true, 'status' => Status::Scheduled]);
    }

    public function test_homepage_is_stale_only_after_thursday_0700_manila_without_picks(): void
    {
        $wed = CarbonImmutable::parse('2026-11-25 12:00', 'Asia/Manila');
        $this->assertFalse(HomepageStatus::isStale($wed));

        $thu = CarbonImmutable::parse('2026-11-26 07:01', 'Asia/Manila');
        $this->assertTrue(HomepageStatus::isStale($thu));

        PickSet::create(['type' => PickSetType::Week, 'week_start' => '2026-11-23', 'status' => Status::Draft]);
        $this->assertTrue(HomepageStatus::isStale($thu), 'a draft set does not count');
    }
}
