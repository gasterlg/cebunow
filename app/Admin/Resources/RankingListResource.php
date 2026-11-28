<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\RankingMethod;
use App\Enums\Role;
use App\Models\RankingList;

class RankingListResource extends Resource
{
    public static string $model = RankingList::class;

    public static string $icon = 'trophy';

    public static string $slug = 'lists';

    public static string $singular = 'Ranking list';

    public static string $plural = 'Rankings & lists';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'edition', 'label' => 'Edition'],
            ['key' => 'method', 'label' => 'Method'],
            ['key' => 'last_checked_at', 'label' => 'Checked', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        $sections = Sections::editorial(checked: true, section: false);
        // Rankings can never be sold: sponsorship section is removed entirely (spec §16.4).
        unset($sections['Sponsorship & disclosure']);

        return array_merge([
            'List' => [
                Field::text('title')->required()->full(),
                Field::slug(),
                Field::text('edition')->help('e.g. 2026')->half(),
                Field::select('method', RankingMethod::class)->required()->half(),
                Field::textarea('intro')->height(3)->full(),
                Field::textarea('criteria')->label('Criteria (“How we rank”)')->height(5)->required()->full(),
                Field::list('panel', Field::text('name')->label('Name'), Field::text('role')->label('Role'))->label('Panel'),
            ],
            'Entries' => [
                Field::rows('entries', 'rank',
                    Field::morph('item', 'venue', 'person', 'organization', 'development')->label('Linked item'),
                    Field::text('label')->label('…or free-text name'),
                    Field::textarea('blurb')->height(3),
                    Field::date('tested_on')->label('Tested on'),
                )->label('Ranked entries (top to bottom)'),
            ],
        ], $sections);
    }
}
