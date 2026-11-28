<?php

namespace App\Models;

use App\Enums\NewsList;
use App\Models\Concerns\HasWorkflow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsletterIssue extends Model
{
    use HasWorkflow;

    protected $guarded = [];

    public function url(): string
    {
        return route('newsletter.issue', [$this->list->value, $this->slug]);
    }

    protected function casts(): array
    {
        return ['list' => NewsList::class, 'sections' => 'array', 'send_at' => 'datetime', 'sent_at' => 'datetime'];
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(NewsletterDelivery::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'partner_id');
    }
}
