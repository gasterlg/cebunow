<?php

namespace Tests\Feature\Admin;

use App\Admin\Csv\Exchange;
use App\Enums\EventSource;
use App\Enums\Role;
use App\Enums\Status;
use App\Livewire\Admin\Analytics;
use App\Livewire\Admin\CsvImport;
use App\Livewire\Admin\Submissions;
use App\Livewire\Admin\VerificationQueue;
use App\Models\Area;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class OperationsTest extends TestCase
{
    use RefreshDatabase;

    private function as(Role $r): User
    {
        $u = User::factory()->create(['role' => $r]);
        $this->actingAs($u);

        return $u;
    }

    private function venue(array $o = []): Venue
    {
        return Venue::create($o + ['name' => 'Dr Smile', 'category' => 'dentist', 'human_verified' => true, 'last_checked_at' => now()->subDays(200),
            'status' => Status::Published, 'published_at' => now()->subYear()]);
    }

    // ------------------------------------------------------ verification queue

    public function test_queue_lists_stale_items_oldest_first_and_marks_them_checked(): void
    {
        $va = $this->as(Role::Va);
        $old = $this->venue(['name' => 'Oldest', 'last_checked_at' => now()->subDays(400)]);
        $this->venue(['name' => 'Older', 'last_checked_at' => now()->subDays(120)]);
        $this->venue(['name' => 'Fresh', 'last_checked_at' => now()->subDays(5)]);

        Livewire::test(VerificationQueue::class)
            ->assertSeeInOrder(['Oldest', 'Older'])->assertDontSee('Fresh')
            ->set('method', 'phone')->call('markChecked', $old->id);

        $old->refresh();
        $this->assertTrue($old->last_checked_at->isToday());
        $this->assertSame($va->id, $old->checked_by);
        $this->assertTrue($old->verified);
        $this->assertSame('phone', $old->check_method->value);
        $this->assertSame(1, $old->revisions()->count());
    }

    public function test_never_checked_items_are_stale_and_drafts_are_ignored(): void
    {
        $this->as(Role::Editor);
        $never = new Venue(['name' => 'Never', 'slug' => 'never', 'category' => 'shop', 'human_verified' => true, 'status' => Status::Published, 'published_at' => now()->subYear()]);
        $never->saveQuietly(); // legacy row: live but never checked (the gate would block creating it now)
        Venue::create(['name' => 'Draft one', 'category' => 'shop']);

        Livewire::test(VerificationQueue::class)->assertSee('Never')->assertSee('never checked')->assertDontSee('Draft one');
    }

    public function test_writer_cannot_open_the_venue_queue(): void
    {
        $this->as(Role::Writer);
        Livewire::test(VerificationQueue::class)->assertForbidden();
    }

    // -------------------------------------------------------- event submissions

    private function submission(array $o = []): array
    {
        return $o + [
            'title' => 'Beach Cleanup', 'category' => 'community', 'date' => now('Asia/Manila')->addDays(5)->toDateString(), 'start_time' => '09:00',
            'venue_text' => 'Mactan Shrine', 'submitter_name' => 'Ana', 'submitter_email' => 'ana@example.com', 'consent' => '1',
            'ts' => Crypt::encryptString((string) (now()->timestamp - 30)),
        ];
    }

    public function test_public_submission_becomes_an_unpublished_draft_in_manila_time(): void
    {
        $this->get('/events/submit')->assertOk()->assertSee('Submit an event');
        $this->post('/events/submit', $this->submission())->assertRedirect(route('events.submit'));

        $e = Event::firstWhere('title', 'Beach Cleanup');
        $this->assertSame(Status::Draft, $e->status);
        $this->assertSame(EventSource::Submission, $e->source);
        $this->assertFalse($e->human_verified);
        $this->assertSame('09:00', $e->start_at->timezone('Asia/Manila')->format('H:i'));
        $this->get($e->url())->assertNotFound(); // not public
        $this->get('/events')->assertDontSee('Beach Cleanup');
    }

    public function test_submissions_reject_bots_and_bad_input(): void
    {
        $this->post('/events/submit', $this->submission(['website' => 'x']))->assertSessionHasErrors('website');
        $this->post('/events/submit', $this->submission(['consent' => null]))->assertSessionHasErrors('consent');
        $this->post('/events/submit', $this->submission(['date' => '2020-01-01']))->assertSessionHasErrors('date');
        $this->post('/events/submit', $this->submission(['ts' => Crypt::encryptString((string) now()->timestamp)]))->assertStatus(422); // too fast
        $this->assertSame(0, Event::count());
    }

    public function test_submissions_are_stripped_of_html_and_never_expose_the_email(): void
    {
        $this->post('/events/submit', $this->submission(['title' => 'Fun <script>x</script>Run', 'description' => '<b>hi</b>']));
        $e = Event::first();
        $this->assertSame('Fun xRun', $e->title);
        $this->assertSame('hi', $e->description);

        $e->forceFill(['human_verified' => true, 'last_checked_at' => now(), 'status' => Status::Published, 'published_at' => now()->subMinute()])->save();
        $this->get($e->url())->assertOk()->assertDontSee('ana@example.com');
    }

    public function test_moderation_queue_reject_and_publish_flow(): void
    {
        $this->post('/events/submit', $this->submission());
        $this->post('/events/submit', $this->submission(['title' => 'Spammy']));
        $this->as(Role::Va);

        Livewire::test(Submissions::class)->assertSee('Beach Cleanup')->assertSee('ana@example.com')
            ->call('startReject', Event::firstWhere('title', 'Spammy')->id)->set('note', 'not real')->call('reject')
            ->assertDontSee('Spammy');

        $this->assertSame(Status::Archived, Event::firstWhere('title', 'Spammy')->status);
        $this->assertSame('not real', Event::firstWhere('title', 'Spammy')->rejection_note);
    }

    // ----------------------------------------------------------------- CSV

    private function csv(string $content): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('import.csv', $content);
    }

    public function test_csv_import_previews_then_creates_drafts_only(): void
    {
        $this->as(Role::Va);
        Area::create(['name' => 'IT Park']);
        $csv = "title,category,start_at,area,is_free,why_go\n"
            ."Jazz Night,concert,2026-12-05 19:00,IT Park,yes,Free jazz\n"
            ."Bad Row,notacategory,2026-12-05 19:00,,no,\n"
            ."Unknown Area,food,2026-12-06 10:00,Atlantis,no,\n";

        $c = Livewire::test(CsvImport::class, ['resource' => 'events'])->set('file', $this->csv($csv));
        $report = $c->get('report');
        $this->assertSame(1, $report['created']);
        $this->assertCount(2, $report['errors']);
        $this->assertSame(0, Event::count(), 'preview must not save');

        $c->call('commit');
        $e = Event::firstWhere('title', 'Jazz Night');
        $this->assertSame(Status::Draft, $e->status);
        $this->assertFalse($e->human_verified);
        $this->assertTrue($e->is_free);
        $this->assertSame('2026-12-05 19:00', $e->start_at->timezone('Asia/Manila')->format('Y-m-d H:i'));
        $this->assertSame(1, Event::count());
    }

    public function test_csv_reimport_updates_drafts_but_skips_published(): void
    {
        $this->as(Role::Va);
        $csv = "name,slug,category,phone\nDr Smile,dr-smile,dentist,111\nLive Clinic,live-clinic,clinic,222\n";
        Venue::create(['name' => 'Live Clinic', 'slug' => 'live-clinic', 'category' => 'clinic', 'human_verified' => true, 'last_checked_at' => now(),
            'status' => Status::Published, 'published_at' => now()->subDay()]);
        Venue::create(['name' => 'Dr Smile', 'slug' => 'dr-smile', 'category' => 'dentist']);

        $file = $this->csv($csv);
        $r = Exchange::import('venues', Exchange::parse($file->getRealPath())['rows'], commit: true);

        $this->assertSame(1, $r['updated']);
        $this->assertCount(1, $r['skipped']);
        $this->assertSame('111', Venue::firstWhere('slug', 'dr-smile')->phone);
        $this->assertNull(Venue::firstWhere('slug', 'live-clinic')->phone);
    }

    public function test_csv_export_neutralises_formula_injection_and_has_utf8_bom(): void
    {
        $this->as(Role::Editor);
        Venue::create(['name' => '=HYPERLINK("http://evil")', 'category' => 'shop', 'summary' => 'Café ₱₱']);

        $res = $this->get('/admin/r/venues/export.csv')->assertOk();
        $body = $res->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $body);
        $this->assertStringContainsString("'=HYPERLINK", $body);
        $this->assertStringNotContainsString("\n=HYPERLINK", $body);
        $this->assertStringContainsString('Café ₱₱', $body);
    }

    public function test_csv_handles_semicolons_bom_and_other_roles_are_blocked(): void
    {
        $f = $this->csv("\xEF\xBB\xBFname;category\nDr Smile;dentist\n");
        $this->assertSame('Dr Smile', Exchange::parse($f->getRealPath())['rows'][0]['name']);
        unset($f);

        $this->as(Role::Writer);
        $this->get('/admin/r/venues/export.csv')->assertNotFound();
    }

    // -------------------------------------------------------------- analytics

    public function test_page_views_are_counted_without_cookies_and_skip_bots_staff_and_dnt(): void
    {
        $this->get('/about');                                        // 404 page: not counted
        $this->withHeader('User-Agent', 'Mozilla/5.0')->get('/events');
        $this->withHeader('User-Agent', 'Mozilla/5.0')->get('/events');
        $this->withHeader('User-Agent', 'Googlebot/2.1')->get('/events');
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0', 'DNT' => '1'])->get('/events');
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/search?q=x');

        $this->assertSame(2, (int) DB::table('page_views')->where('path', '/events')->value('views'));
        $this->assertSame(0, DB::table('page_views')->where('path', '/search')->count());

        $this->as(Role::Editor);
        $this->withHeader('User-Agent', 'Mozilla/5.0')->get('/events');
        $this->assertSame(2, (int) DB::table('page_views')->where('path', '/events')->value('views'));
    }

    public function test_analytics_dashboard_is_for_editors_and_shows_counts(): void
    {
        DB::table('page_views')->insert(['day' => now(config('site.timezone'))->toDateString(), 'path' => '/eat-drink', 'views' => 42]);

        $this->as(Role::Va);
        Livewire::test(Analytics::class)->assertForbidden();

        $this->as(Role::Editor);
        Livewire::test(Analytics::class)->assertSee('/eat-drink')->assertSee('42');
    }
}
