<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\Role;
use App\Models\User;

class UserResource extends Resource
{
    public static string $model = User::class;

    public static string $icon = 'users';

    public static string $slug = 'users';

    public static string $singular = 'Staff user';

    public static string $plural = 'Staff & roles';

    public static string $group = 'Admin';

    public static string $titleColumn = 'name';

    public static function roles(): array
    {
        return []; // admin only
    }

    public static function canDelete(User $u): bool
    {
        return $u->isAdmin();
    }

    public static function searchable(): array
    {
        return ['name', 'email'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'title'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'role', 'label' => 'Role'],
            ['key' => 'created_at', 'label' => 'Created', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        return [
            'Staff user' => [
                Field::text('name')->required()->half(),
                Field::text('email')->required()->unique()->rules('email')->half(),
                Field::select('role', Role::class)->required()->half(),
                Field::password('password')->help('Required for new users; leave blank to keep the current password.')->half(),
            ],
        ];
    }
}
