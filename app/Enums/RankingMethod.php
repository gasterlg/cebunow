<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum RankingMethod: string
{
    use HasOptions;

    case Tested = 'tested';
    case Panel = 'panel';
    case ReaderNominations = 'reader-nominations';
}
