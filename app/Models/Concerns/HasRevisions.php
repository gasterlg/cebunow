<?php

namespace App\Models\Concerns;

use App\Models\Revision;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasRevisions
{
    public static function bootHasRevisions(): void
    {
        static::updated(function ($model) {
            $changes = [];
            foreach ($model->getChanges() as $key => $new) {
                if ($key === 'updated_at') {
                    continue;
                }
                $changes[$key] = ['from' => $model->getOriginal($key), 'to' => $new];
            }
            if ($changes) {
                $model->revisions()->create(['user_id' => auth()->id(), 'changes' => $changes]);
            }
        });
    }

    public function revisions(): MorphMany
    {
        return $this->morphMany(Revision::class, 'revisionable')->latest();
    }
}
