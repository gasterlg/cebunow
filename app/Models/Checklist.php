<?php

namespace App\Models;

use App\Enums\ChecklistTrack;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Checklist extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['track' => ChecklistTrack::class];
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ChecklistStep::class)->orderBy('step_no');
    }
}
