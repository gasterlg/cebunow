<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ChecklistTrack: string
{
    use HasOptions;

    case Visiting = 'visiting';
    case MovingHere = 'moving-here';
}
