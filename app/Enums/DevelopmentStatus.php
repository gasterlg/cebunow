<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Illuminate\Support\Str;

enum DevelopmentStatus: string
{
    use HasOptions;

    case PreSelling = 'pre-selling';
    case UnderConstruction = 'under-construction';
    case Rfo = 'rfo';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Rfo => 'Ready for occupancy (RFO)',
            self::PreSelling => 'Pre-selling',
            default => Str::headline($this->name),
        };
    }
}
