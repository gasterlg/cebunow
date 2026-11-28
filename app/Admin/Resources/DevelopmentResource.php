<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\DevelopmentStatus;
use App\Enums\DevelopmentType;
use App\Enums\Role;
use App\Models\Area;
use App\Models\Development;
use App\Models\Organization;

class DevelopmentResource extends Resource
{
    public static string $model = Development::class;

    public static string $icon = 'building';

    public static string $slug = 'developments';

    public static string $singular = 'Development';

    public static string $plural = 'Developments';

    public static string $titleColumn = 'name';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer];
    }

    public static function with(): array
    {
        return ['developer', 'area'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Project', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'developer.name', 'label' => 'Developer'],
            ['key' => 'area.name', 'label' => 'Area'],
            ['key' => 'dev_status', 'label' => 'Stage'],
            ['key' => 'turnover_year', 'label' => 'Turnover'],
            ['key' => 'last_checked_at', 'label' => 'Checked', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        return array_merge([
            'Project (facts only, no investment advice)' => [
                Field::text('name')->required()->full(),
                Field::slug(),
                Field::textarea('summary')->height(4)->full(),
                Field::belongsTo('developer_id', Organization::class)->label('Developer')->half(),
                Field::belongsTo('area_id', Area::class)->label('Area')->half(),
                Field::select('type', DevelopmentType::class)->required()->half(),
                Field::select('dev_status', DevelopmentStatus::class)->label('Stage')->required()->half(),
                Field::number('turnover_year')->half(),
                Field::number('units_or_towers')->half(),
                Field::text('address')->full(),
                Field::url('official_url')->label('Official URL')->half(),
                Field::textarea('foreign_ownership_note')->height(3)->label('Foreign ownership note (standard 40% condo-rule text; no advice)')->full(),
            ],
            'Prices (optional; sourced + dated)' => [
                Field::number('price_min_php')->label('From (₱)')->half(),
                Field::number('price_max_php')->label('To (₱)')->half(),
                Field::date('price_as_of')->label('Price as of')->half(),
                Field::url('price_source_url')->label('Price source URL')->half(),
            ],
        ], Sections::editorial(checked: true, section: false));
    }
}
