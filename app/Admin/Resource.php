<?php

namespace App\Admin;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Concerns\HasWorkflow;
use App\Models\User;
use BackedEnum;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Describes one manageable content type. The generic Livewire index/form components
 * render everything from this description.
 */
abstract class Resource
{
    /** @var class-string<Model> */
    public static string $model;

    public static string $slug;

    public static string $singular;

    public static string $plural;

    public static string $group = 'Content';

    /** Sidebar icon name (see components/admin/icon.blade.php). */
    public static string $icon = 'file';

    /** Column used for the record title in lists. */
    public static string $titleColumn = 'title';

    /** @return list<Role> roles that may open this resource (admin is always allowed) */
    public static function roles(): array
    {
        return [Role::Editor];
    }

    /** Whether writers/VAs may only touch records still in draft-like states. */
    public static function restrictsContributors(): bool
    {
        return true;
    }

    /** @return array<string, list<Field>> section title => fields */
    abstract public static function form(): array;

    /** @return list<array{key:string,label:string,type?:string}> */
    abstract public static function columns(): array;

    /** @return list<string> */
    public static function searchable(): array
    {
        return [static::$titleColumn];
    }

    /** @return list<string> */
    public static function with(): array
    {
        return [];
    }

    public static function defaultSort(): array
    {
        return ['updated_at', 'desc'];
    }

    public static function usesWorkflow(): bool
    {
        return in_array(HasWorkflow::class, class_uses_recursive(static::$model), true);
    }

    public static function allows(User $u): bool
    {
        return $u->role === Role::Admin || in_array($u->role, static::roles(), true);
    }

    public static function canDelete(User $u): bool
    {
        return in_array($u->role, [Role::Admin, Role::Editor], true);
    }

    public static function canEdit(User $u, ?Model $m): bool
    {
        if (! static::allows($u)) {
            return false;
        }
        if (in_array($u->role, [Role::Admin, Role::Editor], true) || ! $m || ! $m->exists) {
            return true;
        }
        if (! static::usesWorkflow() || ! static::restrictsContributors()) {
            return true;
        }

        return in_array($m->status, [Status::Draft, Status::ChangesRequested, Status::InReview], true);
    }

    /** Statuses the user may move this record to. @return list<Status> */
    public static function transitions(User $u, Model $m): array
    {
        if (! static::usesWorkflow() || ! $m->exists) {
            return [];
        }
        $next = $m->status->next();
        if (in_array($u->role, [Role::Admin, Role::Editor], true)) {
            return $next;
        }

        return array_values(array_filter($next, fn (Status $s) => ! $s->isEditorOnlyTarget()));
    }

    public static function query(): Builder
    {
        return (static::$model)::query()->with(static::with());
    }

    public static function url(string $action = 'index', mixed $id = null): string
    {
        return match ($action) {
            'create' => route('admin.create', static::$slug),
            'edit' => route('admin.edit', [static::$slug, $id]),
            default => route('admin.index', static::$slug),
        };
    }

    public static function recordTitle(Model $m): string
    {
        return (string) ($m->{static::$titleColumn} ?? '#'.$m->getKey());
    }

    /** Render one table cell as plain text (escaped by the view). */
    public static function cell(Model $m, array $col): string
    {
        $v = data_get($m, $col['key']);
        $type = $col['type'] ?? 'text';

        if ($v instanceof BackedEnum) {
            return method_exists($v, 'label') ? $v->label() : (string) $v->value;
        }
        if ($v instanceof \DateTimeInterface) {
            $d = CarbonImmutable::instance($v)->timezone(config('site.timezone'));

            return $type === 'date' ? $d->format('j M Y') : $d->format('j M Y, H:i');
        }
        if (is_bool($v)) {
            return $v ? 'Yes' : '—';
        }

        return $v === null || $v === '' ? '—' : (string) $v;
    }
}
