<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Illuminate\Support\Str;

enum InterviewSector: string
{
    use HasOptions;

    case Hospitality = 'hospitality';
    case Fnb = 'fnb';
    case RealEstate = 'real-estate';
    case FamilyBusiness = 'family-business';
    case ItBpm = 'it-bpm';
    case Startup = 'startup';
    case Design = 'design';
    case Health = 'health';
    case Education = 'education';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Fnb => 'Food & beverage',
            self::ItBpm => 'IT-BPM',
            self::RealEstate => 'Real estate',
            default => Str::headline($this->name),
        };
    }
}
