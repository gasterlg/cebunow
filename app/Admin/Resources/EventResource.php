<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\Audience;
use App\Enums\EventCategory;
use App\Enums\EventSource;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\Area;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Venue;

class EventResource extends Resource
{
    public static string $model = Event::class;

    public static string $icon = 'calendar';

    public static string $slug = 'events';

    public static string $singular = 'Event';

    public static string $plural = 'Events';

    public static function roles(): array
    {
        return [Role::Editor, Role::Va];
    }

    public static function with(): array
    {
        return ['area'];
    }

    public static function defaultSort(): array
    {
        return ['start_at', 'desc'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'start_at', 'label' => 'Starts'],
            ['key' => 'category', 'label' => 'Category'],
            ['key' => 'area.name', 'label' => 'Area'],
            ['key' => 'verification_status', 'label' => 'Verified'],
            ['key' => 'last_checked_at', 'label' => 'Checked', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        $sections = Sections::editorial(checked: true, section: false);
        $sections['Publishing'][] = Field::select('verification_status', VerificationStatus::class)->half();

        return array_merge([
            'Event' => [
                Field::text('title')->required()->full(),
                Field::slug(),
                Field::select('category', EventCategory::class)->required()->half(),
                Field::select('audience', Audience::class)->required()->half(),
                Field::textarea('description')->height(5)->full(),
                Field::text('why_go')->label('Why go (≤140 chars, shown on pick cards)')->max(140)->full(),
                Field::datetime('start_at')->label('Starts (Manila time)')->required()->half(),
                Field::datetime('end_at')->label('Ends (Manila time)')->half(),
                Field::toggle('all_day')->label('Date only (no published start time)')->full()
                    ->help('Tick this when the organiser has not published a start time. The date still comes from Starts, and the time is hidden on the site.'),
                Field::text('recurrence')->label('Recurrence')->half()
                    ->help('e.g. weekly:sat,sun — for recurring markets. Leave blank for one-off events.'),
                Field::date('recurrence_until')->label('Recurs until')->half(),
            ],
            'Where' => [
                Field::belongsTo('venue_id', Venue::class)->label('Venue')->half(),
                Field::text('venue_text')->label('…or free-text venue / address')->half(),
                Field::belongsTo('area_id', Area::class)->label('Area')->half(),
                Field::belongsTo('organizer_id', Organization::class)->label('Organizer')->half(),
            ],
            'Price & tickets' => [
                Field::toggle('is_free')->label('Free entry')->half(),
                Field::url('ticket_url')->label('Ticket URL')->half(),
                Field::number('price_min_php')->label('Price from (₱)')->half(),
                Field::number('price_max_php')->label('Price to (₱)')->half(),
            ],
            'Source' => [
                Field::select('source', EventSource::class)->half(),
                Field::url('source_url')->label('Source URL')->half(),
                Field::toggle('business_brief')->label('Include in Cebu Business Brief')->half(),
            ],
        ], $sections);
    }
}
