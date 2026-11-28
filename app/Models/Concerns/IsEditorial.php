<?php

namespace App\Models\Concerns;

use App\Enums\Section;
use App\Models\Area;
use App\Models\Media;
use App\Models\Organization;
use App\Models\Person;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/** Fields common to every editorial content type (spec §16.4). */
trait IsEditorial
{
    use HasRevisions, HasSlug, HasWorkflow;

    public function initializeIsEditorial(): void
    {
        $this->mergeCasts([
            'is_sponsored' => 'boolean',
            'has_affiliate_links' => 'boolean',
            'ai_assisted' => 'boolean',
            'sources' => 'array',
            'section' => Section::class,
        ]);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'author_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function hero(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'hero_image_id');
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'sponsor_id');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function areas(): MorphToMany
    {
        return $this->morphToMany(Area::class, 'areaable');
    }
}
