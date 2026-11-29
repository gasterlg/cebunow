<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    use HasSlug;

    protected $table = 'people';

    protected $guarded = [];

    public function url(): string
    {
        return route('authors.show', $this->slug);
    }

    protected function casts(): array
    {
        return ['links' => 'array', 'is_staff' => 'boolean', 'is_author' => 'boolean', 'consent_on_file' => 'boolean'];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function authoredInterviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'author_id');
    }

    /** Authors who have at least one published article or interview. */
    public function scopeWithPublishedWork(Builder $query): Builder
    {
        return $query->where('is_author', true)->where(function (Builder $q) {
            $q->whereHas('articles', fn (Builder $q) => $q->published())
                ->orWhereHas('authoredInterviews', fn (Builder $q) => $q->published());
        });
    }

    public function hasPublishedWork(): bool
    {
        return $this->articles()->published()->exists()
            || $this->authoredInterviews()->published()->exists();
    }
}
