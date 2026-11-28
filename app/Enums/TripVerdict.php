<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum TripVerdict: string
{
    use HasOptions;

    case YesEasily = 'yes-easily';
    case TightButYes = 'tight-but-yes';
    case StayOvernight = 'stay-overnight';
}
