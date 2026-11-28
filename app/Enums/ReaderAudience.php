<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ReaderAudience: string
{
    use HasOptions;

    case Visitors = 'visitors';
    case Residents = 'residents';
    case Expats = 'expats';
    case Locals = 'locals';
    case Business = 'business';
}
