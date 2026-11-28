<?php

namespace Database\Seeders;

use App\Enums\PickSetType;
use App\Enums\Section;
use App\Enums\Status;
use App\Models\Area;
use App\Models\Article;
use App\Models\Checklist;
use App\Models\Event;
use App\Models\Interview;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Person;
use App\Models\PickSet;
use App\Models\RankingList;
use App\Models\Venue;
use Illuminate\Database\Seeder;

/**
 * Local-only sample content so the public site has something to show.
 * Everything here is FICTIONAL placeholder text: never run in production.
 *   php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    protected function live(string $class, array $attrs)
    {
        return $class::create($attrs + [
            'human_verified' => true, 'last_checked_at' => now()->subDays(2),
            'status' => Status::Published, 'published_at' => now()->subDay(),
        ]);
    }

    public function run(): void
    {
        abort_if(app()->isProduction(), 1, 'DemoSeeder must not run in production.');
        $this->call(DatabaseSeeder::class);

        $author = Person::firstOrCreate(['name' => 'Demo Editor'], ['role' => 'Editor', 'is_author' => true, 'is_staff' => true, 'bio' => 'Placeholder author for demo content.']);

        foreach (Area::all() as $a) {
            $a->update(['human_verified' => true, 'last_checked_at' => now()->subDays(3), 'status' => Status::Published, 'published_at' => now()->subDays(5),
                'intro' => "Demo intro for {$a->name}. Replace with a real, first-hand guide.", 'body' => "## Living here\n\nDemo text.\n"]);
        }
        $itPark = Area::firstWhere('name', 'IT Park');

        foreach ([['Demo Lechon House', 'restaurant'], ['Demo Dental Clinic', 'dentist'], ['Demo Coworking', 'coworking']] as $i => [$name, $cat]) {
            $this->live(Venue::class, ['name' => $name, 'category' => $cat, 'area_id' => $itPark?->id, 'verified' => true, 'check_method' => 'visit',
                'summary' => 'Demo listing (fictional).', 'address' => 'Demo Street, Cebu City', 'price_level' => 2, 'languages' => ['English'],
                'is_new_opening' => $i === 0, 'opened_on' => now()->subDays(10)]);
        }
        $venue = Venue::first();

        $events = [];
        foreach ([
            ['Demo Sunset Jazz', 'concert', 1, 'Free live jazz by the sea', true],
            ['Demo Night Market', 'market', 2, 'Street food and local makers', true],
            ['Demo Art Opening', 'art', 3, 'New works by Cebu artists', false],
            ['Demo Trail Run', 'sports', 4, 'A 10 km run through the hills', false],
            ['Demo Food Festival', 'food', 5, 'Thirty stalls, one weekend', false],
            ['Demo Comedy Night', 'nightlife', 6, 'Stand-up in English', false],
        ] as [$title, $cat, $days, $why, $free]) {
            $events[] = $this->live(Event::class, ['title' => $title, 'category' => $cat, 'start_at' => now('Asia/Manila')->addDays($days)->setTime(18, 0)->utc(),
                'venue_id' => $venue?->id, 'area_id' => $itPark?->id, 'why_go' => $why, 'is_free' => $free, 'price_min_php' => $free ? null : 500,
                'verification_status' => 'verified']);
        }
        $this->live(Event::class, ['title' => 'Demo Weekend Market', 'category' => 'market', 'start_at' => now('Asia/Manila')->subWeeks(2)->setTime(8, 0)->utc(),
            'recurrence' => 'weekly:sat,sun', 'venue_text' => 'Demo Park, Cebu City', 'is_free' => true, 'why_go' => 'Local produce and crafts']);

        $mk = function (PickSetType $type, array $items) {
            $set = PickSet::create(['type' => $type, 'week_start' => now('Asia/Manila')->startOfWeek()->toDateString(), 'status' => Status::Draft,
                'human_verified' => true, 'last_checked_at' => now(), 'editor_note' => 'Demo picks. Replace with your own.']);
            foreach ($items as $i => $e) {
                $set->items()->create(['item_type' => 'event', 'item_id' => $e->id, 'position' => $i, 'why_go' => $e->why_go]);
            }
            $set->update(['status' => Status::Published, 'published_at' => now()->subHour()]);
        };
        $mk(PickSetType::Week, array_slice($events, 0, 5));
        $mk(PickSetType::Weekend, array_slice($events, 0, 6));

        $guide = $this->live(Article::class, ['title' => 'Demo: Mactan airport to the city', 'section' => Section::FirstTime, 'kind' => 'guide', 'author_id' => $author->id,
            'dek' => 'Every option, honestly compared (demo).', 'body' => "## Grab\n\nDemo content.\n\n## Taxi\n\nMore demo content."]);
        $this->live(Article::class, ['title' => 'Demo: Cost of living in Cebu', 'section' => Section::Living, 'kind' => 'guide', 'is_pinned' => true, 'author_id' => $author->id, 'body' => 'Demo.']);
        $this->live(Article::class, ['title' => 'Demo: Visa options overview', 'section' => Section::Living, 'kind' => 'guide', 'legal_disclaimer' => 'visa', 'is_pinned' => true, 'author_id' => $author->id, 'body' => 'Demo.']);
        $this->live(Article::class, ['title' => 'Demo: Moalboal day trip', 'section' => Section::DayTrips, 'kind' => 'trip', 'verdict' => 'tight-but-yes', 'travel_time' => '3 h each way',
            'cost_per_person_php' => 2500, 'distance_km' => 90, 'author_id' => $author->id, 'body' => 'Demo.']);

        $cl = Checklist::firstWhere('track', 'visiting');
        $cl?->steps()->create(['step_no' => 1, 'label' => 'Airport → city', 'article_id' => $guide->id]);
        $cl?->steps()->create(['step_no' => 2, 'label' => 'SIM / eSIM']);

        $org = Organization::create(['name' => 'Demo Hospitality Group', 'kind' => 'company']);
        $p = Person::create(['name' => 'Demo Founder', 'role' => 'Founder & CEO', 'consent_on_file' => true]);
        $this->live(Interview::class, ['title' => 'Demo: building a restaurant group in Cebu', 'person_id' => $p->id, 'organization_id' => $org->id, 'is_featured' => true,
            'photo_release_signed' => true, 'pull_quote' => 'Cebu rewards patience.', 'body' => "**What brought you to Cebu?**\n\nDemo answer.", 'business_brief' => true, 'author_id' => $author->id]);

        $list = $this->live(RankingList::class, ['title' => 'Demo: best coffee in IT Park', 'edition' => '2026', 'method' => 'tested',
            'criteria' => "We visited each café anonymously and scored coffee, service and value.\nNo placement is sold.", 'intro' => 'A demo list.']);
        $list->entries()->create(['rank' => 1, 'item_type' => 'venue', 'item_id' => $venue->id, 'blurb' => 'Demo blurb.', 'tested_on' => now()->subWeek()]);

        Page::query()->each(fn ($pg) => $pg->update(['human_verified' => true, 'status' => Status::Published, 'published_at' => now()->subDay(),
            'body' => "# {$pg->title}\n\nDemo placeholder text. Write the real page before launch."]));
    }
}
