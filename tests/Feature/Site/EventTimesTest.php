<?php

namespace Tests\Feature\Site;

use App\Enums\Status;
use App\Models\Event;
use App\Models\User;
use App\Support\Card;
use App\Support\Manila;
use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EventTimesTest extends TestCase
{
    use RefreshDatabase;

    private const FRANCO = 'franco-the-rebirth-live-in-cebu-2026-11-28';

    private function migration(): Migration
    {
        return require base_path('database/migrations/2026_11_28_210000_fix_script_inserted_event_times_to_utc.php');
    }

    /** Insert like the old editorial scripts did: Manila wall-clock saved as if it were UTC. */
    private function scriptEvent(string $slug, string $start, ?string $end = null): int
    {
        return DB::table('events')->insertGetId([
            'title' => $slug, 'slug' => $slug, 'category' => 'concert', 'start_at' => $start, 'end_at' => $end,
            'status' => Status::Draft->value, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function raw(int $id): object
    {
        return DB::table('events')->where('id', $id)->first(['start_at', 'end_at']);
    }

    public function test_the_migration_shifts_script_inserted_events_once_and_down_restores_them(): void
    {
        $franco = $this->scriptEvent(self::FRANCO, '2026-11-28 20:00:00', '2026-11-28 22:00:00');
        $dagan = $this->scriptEvent('dagan-cebu-2026-gatewalk-mandaue', '2026-11-29 00:00:00');
        $other = $this->scriptEvent('admin-entered-event', '2026-12-01 10:00:00');

        $m = $this->migration();
        $m->up();
        $m->up(); // idempotent

        $this->assertSame('2026-11-28 12:00:00', $this->raw($franco)->start_at);
        $this->assertSame('2026-11-28 14:00:00', $this->raw($franco)->end_at);
        $this->assertSame('2026-11-28 16:00:00', $this->raw($dagan)->start_at); // 00:00 Manila on 29 Nov
        $this->assertNull($this->raw($dagan)->end_at);
        $this->assertSame('2026-12-01 10:00:00', $this->raw($other)->start_at, 'events not on the list are untouched');

        $event = Event::find($franco);
        $this->assertSame('Saturday 28 November 2026, 8:00pm – 10:00pm', $event->whenLabel());
        $this->assertSame('Sunday 29 November 2026, 12:00am', Event::find($dagan)->whenLabel());

        $m->down();
        $this->assertSame('2026-11-28 20:00:00', $this->raw($franco)->start_at);
        $this->assertSame('2026-11-28 22:00:00', $this->raw($franco)->end_at);
        $this->assertSame('2026-11-29 00:00:00', $this->raw($dagan)->start_at);
    }

    public function test_an_event_whose_times_were_edited_in_the_admin_is_left_alone(): void
    {
        $id = $this->scriptEvent(self::FRANCO, '2026-11-28 12:00:00'); // already correct UTC
        DB::table('revisions')->insert([
            'revisionable_type' => 'event', 'revisionable_id' => $id, 'user_id' => User::factory()->create()->id,
            'changes' => json_encode(['start_at' => ['from' => 'x', 'to' => '2026-11-28 12:00:00']]),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->migration()->up();

        $this->assertSame('2026-11-28 12:00:00', $this->raw($id)->start_at);
    }

    public function test_when_label_handles_times_ranges_and_date_only_runs(): void
    {
        $utc = fn (string $manila) => CarbonImmutable::parse($manila, 'Asia/Manila')->utc();

        $this->assertSame('Saturday 28 November 2026, 3:00pm – Sunday 6 December 2026',
            Manila::whenLabel($utc('2026-11-28 15:00'), $utc('2026-12-06 23:59')));
        $this->assertSame('Friday 13 November 2026, 12:00am – Sunday 29 November 2026',
            Manila::whenLabel($utc('2026-11-13 00:00'), $utc('2026-11-29 23:59')));
        $this->assertSame('Friday 13 November 2026 – Sunday 29 November 2026',
            Manila::whenLabel($utc('2026-11-13 00:00'), $utc('2026-11-29 23:59'), allDay: true));
        $this->assertSame('Saturday 20 November 2027, 10:00am – Monday 3 January 2028, 9:00pm',
            Manila::whenLabel($utc('2027-11-20 10:00'), $utc('2028-01-03 21:00')));
        $this->assertSame('Sunday 29 November 2026, 12:00am',
            Manila::whenLabel($utc('2026-11-29 00:00')));
        $this->assertSame('Sunday 29 November 2026',
            Manila::whenLabel($utc('2026-11-29 00:00'), allDay: true));
    }

    public function test_date_only_events_omit_midnight_on_public_pages_and_schema(): void
    {
        $franco = $this->liveEvent([
            'title' => 'FRANCO: The Rebirth, live in Cebu',
            'slug' => self::FRANCO,
            'start_at' => '2026-11-28 12:00:00', // 8:00pm Manila
            'end_at' => '2026-11-28 14:00:00',
            'venue_text' => 'Waterfront Cebu City Hotel',
        ]);
        $dagan = $this->liveEvent([
            'title' => 'Dagan Cebu 2026',
            'slug' => 'dagan-cebu-2026-gatewalk-mandaue',
            'start_at' => '2026-11-28 16:00:00', // midnight 29 Nov Manila
            'all_day' => true,
            'venue_text' => 'Gatewalk Central',
        ]);
        $midnightGig = $this->liveEvent([
            'title' => 'Midnight Set',
            'slug' => 'midnight-set',
            'start_at' => '2026-11-28 16:00:00',
            'all_day' => false,
            'venue_text' => 'Demo Hall',
        ]);

        $this->assertSame('Saturday 28 November 2026, 8:00pm – 10:00pm', $franco->whenLabel());
        $this->assertSame('Sat 28 Nov, 8:00pm', $franco->whenShort());
        $this->assertSame('Sunday 29 November 2026', $dagan->whenLabel());
        $this->assertSame('Sun 29 Nov', $dagan->whenShort());
        $this->assertSame('Sunday 29 November 2026, 12:00am', $midnightGig->whenLabel());
        $this->assertSame('Sun 29 Nov, 12:00am', $midnightGig->whenShort());

        $this->get($franco->url())->assertOk()
            ->assertSee('Saturday 28 November 2026, 8:00pm – 10:00pm')
            ->assertSee('"startDate":"2026-11-28T20:00:00+08:00"', false)
            ->assertDontSee('12:00am');

        $this->get($dagan->url())->assertOk()
            ->assertSee('Sunday 29 November 2026')
            ->assertDontSee('12:00am')
            ->assertSee('"startDate":"2026-11-29"', false)
            ->assertDontSee('"startDate":"2026-11-29T00:00:00+08:00"', false);

        $this->assertSame('Sat 28 Nov, 8:00pm', explode(' · ', Card::from($franco)['meta'])[0]);
        $this->assertSame('Sun 29 Nov', explode(' · ', Card::from($dagan)['meta'])[0]);
        $this->assertSame('Sun 29 Nov, 12:00am', explode(' · ', Card::from($midnightGig)['meta'])[0]);

        $cal = $this->get('/events?from=2026-11-28&to=2026-11-29')->assertOk();
        $cal->assertSee('FRANCO: The Rebirth, live in Cebu')
            ->assertSee('8:00pm')
            ->assertSee('Dagan Cebu 2026')
            ->assertSee('Midnight Set')
            ->assertSee('12:00am');
        $html = $cal->getContent();
        $this->assertMatchesRegularExpression(
            '/<time datetime="2026-11-29"[^>]*>\s*<\/time>[\s\S]*?Dagan Cebu 2026/',
            $html
        );
        $this->assertMatchesRegularExpression('/datetime="2026-11-28T20:00:00\+08:00"[^>]*>8:00pm/', $html);
        $this->assertMatchesRegularExpression('/datetime="2026-11-29T00:00:00\+08:00"[^>]*>12:00am[\s\S]*?Midnight Set/', $html);
    }

    /** @param  array<string, mixed>  $attrs */
    private function liveEvent(array $attrs): Event
    {
        return Event::create($attrs + [
            'category' => 'concert',
            'human_verified' => true,
            'last_checked_at' => now()->subDay(),
            'status' => Status::Published,
            'published_at' => now()->subHour(),
        ]);
    }
}
