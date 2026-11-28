<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ListingTier: string
{
    use HasOptions;

    case Free = 'free';
    case Enhanced = 'enhanced';
}
