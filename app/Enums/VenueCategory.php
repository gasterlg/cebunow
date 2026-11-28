<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Illuminate\Support\Str;

enum VenueCategory: string
{
    use HasOptions;

    case Restaurant = 'restaurant';
    case Cafe = 'cafe';
    case Bar = 'bar';
    case Doctor = 'doctor';
    case Dentist = 'dentist';
    case Clinic = 'clinic';
    case Lawyer = 'lawyer';
    case Accountant = 'accountant';
    case Coworking = 'coworking';
    case Shop = 'shop';
    case Grocery = 'grocery';
    case TourOperator = 'tour-operator';
    case Service = 'service';

    public function label(): string
    {
        return match ($this) {
            self::Cafe => 'Café',
            default => Str::headline($this->name),
        };
    }
}
