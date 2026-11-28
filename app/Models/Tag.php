<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasSlug;

    public function url(): string
    {
        return route('tags.show', $this->slug);
    }

    protected $guarded = [];
}
