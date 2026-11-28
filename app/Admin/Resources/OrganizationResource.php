<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\OrganizationKind;
use App\Enums\Role;
use App\Models\Organization;

class OrganizationResource extends Resource
{
    public static string $model = Organization::class;

    public static string $icon = 'layers';

    public static string $slug = 'organizations';

    public static string $singular = 'Organization';

    public static string $plural = 'Organizations';

    public static string $titleColumn = 'name';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer, Role::Va];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'title'],
            ['key' => 'kind', 'label' => 'Kind'],
            ['key' => 'sector', 'label' => 'Sector'],
            ['key' => 'website', 'label' => 'Website'],
        ];
    }

    public static function form(): array
    {
        return [
            'Organization' => [
                Field::text('name')->required()->half(),
                Field::slug(),
                Field::select('kind', OrganizationKind::class)->required()->half(),
                Field::text('sector')->half(),
                Field::url('website')->full(),
                Field::textarea('description')->height(4)->full(),
            ],
        ];
    }
}
