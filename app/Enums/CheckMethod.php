<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum CheckMethod: string
{
    use HasOptions;

    case Phone = 'phone';
    case Visit = 'visit';
    case OfficialSite = 'official-site';
}
