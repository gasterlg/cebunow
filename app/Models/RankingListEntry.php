<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class RankingListEntry extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['tested_on' => 'date'];
    }

    public function list(): BelongsTo
    {
        return $this->belongsTo(RankingList::class, 'ranking_list_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_id');
    }
}
