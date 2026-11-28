<?php

namespace App\Models;

use App\Enums\DevelopmentStatus;
use App\Enums\DevelopmentType;
use App\Models\Concerns\IsEditorial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Development extends Model
{
    use IsEditorial {
        publishProblems as protected baseProblems;
    }

    protected $guarded = [];

    public function url(): string
    {
        return route('developments.show', $this->slug);
    }

    protected function casts(): array
    {
        return [
            'type' => DevelopmentType::class,
            'dev_status' => DevelopmentStatus::class,
            'price_as_of' => 'date',
        ];
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'developer_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function requiresCheckedAt(): bool
    {
        return true;
    }

    /** Facts only: prices need a source and an as-of date (spec §16.4). */
    public function publishProblems(): array
    {
        $p = $this->baseProblems();
        if (($this->price_min_php || $this->price_max_php) && (! $this->price_as_of || blank($this->price_source_url))) {
            $p[] = 'Prices need an “as of” date and a source URL.';
        }

        return $p;
    }
}
