<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Illuminate\Support\Str;

enum Role: string
{
    use HasOptions;

    case Admin = 'admin';
    case Editor = 'editor';
    case Writer = 'writer';
    case Va = 'va';

    public function label(): string
    {
        return match ($this) {
            self::Va => 'VA / Researcher',
            self::Writer => 'Writer / Photographer',
            default => Str::headline($this->name),
        };
    }
}
