<?php

namespace App\Models;

use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasWorkflow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasRevisions, HasSlug, HasWorkflow;

    protected $guarded = [];

    public function url(): string
    {
        return route('neighbourhoods.show', $this->slug);
    }

    protected function casts(): array
    {
        return ['best_for' => 'array', 'sources' => 'array', 'featured_on_home' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function hero(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'hero_image_id');
    }

    public function requiresCheckedAt(): bool
    {
        return true;
    }
}
