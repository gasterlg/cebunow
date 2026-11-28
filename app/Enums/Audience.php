<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum Audience: string
{
    use HasOptions;

    case General = 'general';
    case Business = 'business';
}
