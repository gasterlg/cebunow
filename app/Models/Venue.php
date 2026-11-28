<?php

namespace App\Models;

use App\Enums\CheckMethod;
use App\Enums\ListingTier;
use App\Enums\VenueCategory;
use App\Models\Concerns\IsEditorial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venue extends Model
{
    use IsEditorial;

    protected $guarded = [];

    public function url(): string
    {
        return route('directory.show', [$this->category->value, $this->slug]);
    }

    protected function casts(): array
    {
        return [
            'category' => VenueCategory::class,
            'check_method' => CheckMethod::class,
            'listing_tier' => ListingTier::class,
            'social_links' => 'array',
            'opening_hours' => 'array',
            'languages' => 'array',
            'verified' => 'boolean',
            'is_new_opening' => 'boolean',
            'opened_on' => 'date',
            'lat' => 'float',
            'lng' => 'float',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function requiresCheckedAt(): bool
    {
        return true;
    }
}
