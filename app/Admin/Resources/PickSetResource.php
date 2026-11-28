<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\PickSetType;
use App\Enums\Role;
use App\Models\PickSet;

class PickSetResource extends Resource
{
    public static string $model = PickSet::class;

    public static string $icon = 'list';

    public static string $slug = 'pick-sets';

    public static string $singular = 'Pick set';

    public static string $plural = 'Weekly picks';

    public static function roles(): array
    {
        return [Role::Editor, Role::Va];
    }

    public static function defaultSort(): array
    {
        return ['week_start', 'desc'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'week_start', 'label' => 'Week of', 'type' => 'title'],
            ['key' => 'type', 'label' => 'Type'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'publish_at', 'label' => 'Goes live'],
            ['key' => 'last_checked_at', 'label' => 'Checked', 'type' => 'date'],
        ];
    }

    public static function searchable(): array
    {
        return ['title', 'editor_note'];
    }

    public static function recordTitle($m): string
    {
        return ucfirst($m->type->value).' picks · week of '.$m->week_start->format('j M Y');
    }

    public static function form(): array
    {
        return [
            'Pick set' => [
                Field::select('type', PickSetType::class)->required()->half(),
                Field::date('week_start')->label('Week starting (any day of that week)')->required()->half(),
                Field::datetime('publish_at')->label('Go-live (Manila time)')->half()
                    ->help('Default: Thursday 07:00 of that week.'),
                Field::datetime('last_checked_at')->label('Last checked (Manila time)')->half(),
                Field::textarea('editor_note')->height(3)->full(),
                Field::toggle('human_verified')->label('A human has verified every date, time and price')->full(),
            ],
            'Picks (in order; 5 for week, 6 for weekend)' => [
                Field::rows('items', 'position',
                    Field::morph('item', 'event', 'article')->label('Event or article')->required(),
                    Field::text('why_go')->label('Why go (≤140)')->max(140),
                )->label('Picks'),
            ],
        ];
    }
}
