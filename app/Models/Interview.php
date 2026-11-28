<?php

namespace App\Models;

use App\Enums\InterviewSector;
use App\Enums\InterviewSeries;
use App\Models\Concerns\IsEditorial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    use IsEditorial {
        publishProblems as protected baseProblems;
    }

    protected $guarded = [];

    public function url(): string
    {
        return route('people.show', $this->slug);
    }

    protected function casts(): array
    {
        return [
            'sector' => InterviewSector::class,
            'series' => InterviewSeries::class,
            'interview_date' => 'date',
            'photo_release_signed' => 'boolean',
            'approved_by_subject' => 'boolean',
            'is_featured' => 'boolean',
            'business_brief' => 'boolean',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function portrait(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'portrait_id');
    }

    /** Spec §16.4: a signed photo release is required for the portrait. */
    public function publishProblems(): array
    {
        $p = $this->baseProblems();
        if (! $this->photo_release_signed) {
            $p[] = 'A signed photo release is required before an interview goes live.';
        }

        return $p;
    }
}
