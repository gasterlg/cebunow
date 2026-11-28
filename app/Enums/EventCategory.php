<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum EventCategory: string
{
    use HasOptions;

    case Concert = 'concert';
    case Food = 'food';
    case Market = 'market';
    case Art = 'art';
    case Festival = 'festival';
    case Nightlife = 'nightlife';
    case Family = 'family';
    case Sports = 'sports';
    case Business = 'business';
    case Community = 'community';
}
