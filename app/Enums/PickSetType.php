<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum PickSetType: string
{
    use HasOptions;

    case Week = 'week';
    case Weekend = 'weekend';
    case Today = 'today';
}
