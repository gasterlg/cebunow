<?php

namespace App\Models;

use App\Enums\RankingMethod;
use App\Models\Concerns\IsEditorial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RankingList extends Model
{
    use IsEditorial;

    protected $guarded = [];

    public function url(): string
    {
        return route('lists.show', $this->slug);
    }

    protected function casts(): array
    {
        return ['method' => RankingMethod::class, 'panel' => 'array'];
    }

    public function entries(): HasMany
    {
        return $this->hasMany(RankingListEntry::class)->orderBy('rank');
    }

    public function requiresCheckedAt(): bool
    {
        return true;
    }
}
