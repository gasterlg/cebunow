<?php

namespace App\Models;

use App\Enums\ArticleKind;
use App\Enums\Cadence;
use App\Enums\LegalDisclaimer;
use App\Enums\TripVerdict;
use App\Models\Concerns\IsEditorial;
use App\Support\Markdown;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    use IsEditorial;

    protected $guarded = [];

    public function url(): string
    {
        return route('articles.show', [$this->section?->urlPrefix() ?? 'live', $this->slug]);
    }

    protected function casts(): array
    {
        return [
            'kind' => ArticleKind::class,
            'cadence' => Cadence::class,
            'verdict' => TripVerdict::class,
            'legal_disclaimer' => LegalDisclaimer::class,
            'audiences' => 'array',
            'is_new_opening' => 'boolean',
            'is_pinned' => 'boolean',
            'business_brief' => 'boolean',
            'distance_km' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $a) {
            $a->reading_time = max(1, (int) ceil(str_word_count(strip_tags((string) $a->body)) / 220));
        });
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function excerpt(int $words = 30): string
    {
        return $this->dek ?: Str::words(trim(strip_tags((string) Markdown::render($this->body))), $words);
    }
}
