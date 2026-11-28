<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
