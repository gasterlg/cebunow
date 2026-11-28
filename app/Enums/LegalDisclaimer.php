<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum LegalDisclaimer: string
{
    use HasOptions;

    case None = 'none';
    case Visa = 'visa';
    case Property = 'property';
    case Health = 'health';
}
