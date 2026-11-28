<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\Role;
use App\Models\Area;

class AreaResource extends Resource
{
    public static string $model = Area::class;

    public static string $icon = 'map';

    public static string $slug = 'areas';

    public static string $singular = 'Area';

    public static string $plural = 'Neighbourhoods';

    public static string $titleColumn = 'name';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer, Role::Va];
    }

    public static function defaultSort(): array
    {
        return ['sort_order', 'asc'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Area', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'city', 'label' => 'City'],
            ['key' => 'featured_on_home', 'label' => 'On home'],
            ['key' => 'last_checked_at', 'label' => 'Checked', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        return [
            'Area' => [
                Field::text('name')->required()->half(),
                Field::slug(),
                Field::text('city')->help('Cebu City, Mandaue, Lapu-Lapu, Talisay …')->half(),
                Field::belongsTo('parent_id', Area::class)->label('Parent area')->half(),
                Field::text('one_liner')->label('One-liner (personality)')->full(),
                Field::tags('best_for')->label('Best for')->half(),
                Field::number('sort_order')->half(),
                Field::toggle('featured_on_home')->label('Show on homepage grid')->half(),
                Field::textarea('intro')->height(4)->full(),
                Field::markdown('body')->label('Guide (Markdown)')->height(18),
                Field::textarea('rent_notes')->label('Rent notes (cite sources + date)')->height(3)->full(),
                Field::textarea('transport_notes')->height(3)->full(),
                Field::number('lat')->label('Centre latitude')->half(),
                Field::number('lng')->label('Centre longitude')->half(),
            ],
            'Publishing' => [
                Field::media('hero_image_id')->label('Hero image')->half(),
                Field::datetime('last_checked_at')->label('Last checked (Manila time)')->half(),
                Field::datetime('published_at')->label('Publish at (Manila time)')->half(),
                Field::toggle('human_verified')->label('A human has verified every fact')->full(),
                Field::list('sources', Field::text('label')->label('Label'), Field::url('url')->label('URL'))->label('Sources'),
            ],
        ];
    }
}
