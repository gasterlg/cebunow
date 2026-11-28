<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\Role;
use App\Models\Person;

class PersonResource extends Resource
{
    public static string $model = Person::class;

    public static string $icon = 'user';

    public static string $slug = 'people';

    public static string $singular = 'Person';

    public static string $plural = 'People (authors & interviewees)';

    public static string $titleColumn = 'name';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer, Role::Va];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'title'],
            ['key' => 'role', 'label' => 'Role'],
            ['key' => 'is_author', 'label' => 'Author'],
            ['key' => 'consent_on_file', 'label' => 'Consent'],
        ];
    }

    public static function searchable(): array
    {
        return ['name', 'role'];
    }

    public static function form(): array
    {
        return [
            'Person' => [
                Field::text('name')->required()->half(),
                Field::slug(),
                Field::text('role')->label('Role / title')->half(),
                Field::url('linkedin_url')->label('LinkedIn URL')->half(),
                Field::media('photo_id')->label('Photo')->half(),
                Field::textarea('bio')->height(5)->full(),
                Field::toggle('is_author')->label('Appears as an author (gets an author page)')->half(),
                Field::toggle('is_staff')->label('Staff')->half(),
                Field::toggle('consent_on_file')->label('Consent on file (interviewees)')->half(),
                Field::list('links', Field::text('label')->label('Label'), Field::url('url')->label('URL'))->label('Other links'),
            ],
        ];
    }
}
