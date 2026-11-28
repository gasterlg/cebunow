<?php

namespace App\Models;

use App\Enums\OrganizationKind;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasSlug;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['kind' => OrganizationKind::class];
    }
}
