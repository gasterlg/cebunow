<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Correction extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['corrected_at' => 'datetime', 'is_public' => 'boolean'];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
