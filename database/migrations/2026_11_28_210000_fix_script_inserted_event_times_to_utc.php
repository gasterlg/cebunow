<?php

use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Events 8–21 were inserted by editorial scripts that saved Manila wall-clock times into
 * events.start_at / end_at. The app stores UTC and displays through App\Support\Manila, so
 * every one of them showed 8 hours late (FRANCO, Sat 28 Nov 8:00 PM, rendered as "Sun 4:00am").
 *
 * This subtracts 8 hours (Asia/Manila is UTC+8, no DST) from start_at and end_at for exactly
 * those events. Date-only events (stored at 00:00) become 16:00 UTC the day before, which is
 * 00:00 Manila again, so they keep showing the right date with no fake time.
 *
 * Admin-entered, CSV-imported and public-submitted events already convert Manila -> UTC
 * (Field::datetime, Csv\Exchange, EventSubmissionController), so they are NOT touched.
 * Demo events 1–7 are a different seed issue and are NOT touched.
 *
 * Idempotent: every shifted event is recorded in event_time_fixes with its original values and
 * is skipped on any later run. An event is also skipped if its start/end was ever edited through
 * the admin (a revision touching start_at/end_at exists), because then it is already correct.
 * Matching is by slug (stable across databases), not by id.
 */
return new class extends Migration
{
    private const SHIFT_HOURS = 8;

    /** @var list<string> */
    private const SLUGS = [
        'franco-the-rebirth-live-in-cebu-2026-11-28',                 // 8
        'disney-on-ice-lets-dance-sm-seaside-cebu-arena-2026',        // 9
        'dagan-cebu-2026-gatewalk-mandaue',                           // 10
        'sm-seaside-skypark-christmas-illumination-2026',             // 11
        'sm-city-cebu-holiday-stars-meet-and-greet-2026-11',          // 12
        'ayala-center-cebu-christmas-harmonies-2026',                 // 13
        'urbanimal-exhibit-sm-j-mall-2026',                           // 14
        'holiday-collective-sm-j-mall-2026',                          // 15
        'ayala-center-cebu-christmas-harmonies-2026-12',              // 16
        'mahi-center-cebuano-christmas-tree-2026',                    // 17
        'holiday-collective-kitsune-grove-sm-j-mall-2026-12',         // 18
        'nustar-christmas-village-of-love-2026',                      // 19
        'ayala-malls-central-bloc-paws-for-christmas-2026',           // 20
        'sm-city-cebu-holiday-bazaar-2026',                           // 21
    ];

    public function up(): void
    {
        if (! Schema::hasTable('event_time_fixes')) {
            Schema::create('event_time_fixes', function (Blueprint $t) {
                $t->unsignedBigInteger('event_id')->primary();
                $t->string('slug');
                // Plain strings on purpose: no timezone conversion by the database.
                $t->string('original_start_at', 19);
                $t->string('original_end_at', 19)->nullable();
                $t->string('fixed_start_at', 19);
                $t->string('fixed_end_at', 19)->nullable();
                $t->timestamp('fixed_at')->nullable();
            });
        }

        DB::transaction(function () {
            foreach (DB::table('events')->whereIn('slug', self::SLUGS)->orderBy('id')->get(['id', 'slug', 'start_at', 'end_at']) as $e) {
                if (DB::table('event_time_fixes')->where('event_id', $e->id)->exists()) {
                    continue; // already shifted
                }
                if ($this->editedThroughAdmin($e->id)) {
                    continue; // admin form already saved correct UTC
                }

                $start = $this->shift($e->start_at);
                $end = $e->end_at ? $this->shift($e->end_at) : null;

                DB::table('event_time_fixes')->insert([
                    'event_id' => $e->id,
                    'slug' => $e->slug,
                    'original_start_at' => (string) $e->start_at,
                    'original_end_at' => $e->end_at ? (string) $e->end_at : null,
                    'fixed_start_at' => $start,
                    'fixed_end_at' => $end,
                    'fixed_at' => now(),
                ]);

                // Query builder on purpose: no model events, so updated_at and revisions stay untouched.
                DB::table('events')->where('id', $e->id)->update(['start_at' => $start, 'end_at' => $end]);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('event_time_fixes')) {
            return;
        }

        DB::transaction(function () {
            foreach (DB::table('event_time_fixes')->orderBy('event_id')->get() as $f) {
                $current = DB::table('events')->where('id', $f->event_id)->first(['start_at', 'end_at']);
                // Only restore if nobody has changed the times since the fix.
                if ($current
                    && (string) $current->start_at === $f->fixed_start_at
                    && ($current->end_at ? (string) $current->end_at : null) === $f->fixed_end_at) {
                    DB::table('events')->where('id', $f->event_id)->update([
                        'start_at' => $f->original_start_at,
                        'end_at' => $f->original_end_at,
                    ]);
                }
            }
        });

        Schema::dropIfExists('event_time_fixes');
    }

    private function shift(string $value): string
    {
        return CarbonImmutable::parse($value, 'UTC')->subHours(self::SHIFT_HOURS)->format('Y-m-d H:i:s');
    }

    private function editedThroughAdmin(int $eventId): bool
    {
        return DB::table('revisions')
            ->where('revisionable_type', 'event')
            ->where('revisionable_id', $eventId)
            ->get(['changes'])
            ->contains(fn ($r) => str_contains((string) $r->changes, '"start_at"') || str_contains((string) $r->changes, '"end_at"'));
    }
};
