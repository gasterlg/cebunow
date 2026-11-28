<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Illuminate\Support\Str;

enum Section: string
{
    use HasOptions;

    case WhatsOn = 'whats-on';
    case EatDrink = 'eat-drink';
    case Neighbourhoods = 'neighbourhoods';
    case DayTrips = 'day-trips';
    case FirstTime = 'first-time';
    case Living = 'living';
    case MoneyWork = 'money-work';
    case Property = 'property';
    case People = 'people';
    case Directory = 'directory';
    case Culture = 'culture';

    public function label(): string
    {
        return match ($this) {
            self::WhatsOn => 'What’s On',
            self::EatDrink => 'Eat & Drink',
            self::DayTrips => 'Islands & Day Trips',
            self::FirstTime => 'First Time in Cebu',
            self::Living => 'Living in Cebu',
            self::MoneyWork => 'Money & Work',
            self::Property => 'Property & Developments',
            self::People => 'Business & People',
            self::Culture => 'Culture & Shopping',
            default => Str::headline($this->name),
        };
    }

    /** URL segment for article detail pages. */
    public function urlPrefix(): string
    {
        return match ($this) {
            self::Living, self::MoneyWork, self::Property => 'live',
            self::Neighbourhoods, self::Directory, self::People => 'guides',
            default => $this->value,
        };
    }
}
