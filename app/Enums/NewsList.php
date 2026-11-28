<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum NewsList: string
{
    use HasOptions;

    case ThisWeek = 'this-week';
    case BusinessBrief = 'business-brief';
}
