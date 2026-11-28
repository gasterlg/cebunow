<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DevelopmentType: string
{
    use HasOptions;

    case Condo = 'condo';
    case Township = 'township';
    case MixedUse = 'mixed-use';
    case HouseAndLot = 'house-and-lot';
}
