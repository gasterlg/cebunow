<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum Cadence: string
{
    use HasOptions;

    case Evergreen = 'evergreen';
    case Weekly = 'weekly';
    case Seasonal = 'seasonal';
    case Data = 'data';
}
