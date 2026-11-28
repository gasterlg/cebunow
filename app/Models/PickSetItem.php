<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PickSetItem extends Model
{
    protected $guarded = [];

    public function set(): BelongsTo
    {
        return $this->belongsTo(PickSet::class, 'pick_set_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }
}
