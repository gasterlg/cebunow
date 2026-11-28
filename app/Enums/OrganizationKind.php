<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum OrganizationKind: string
{
    use HasOptions;

    case Company = 'company';
    case Sponsor = 'sponsor';
    case Developer = 'developer';
    case Chamber = 'chamber';
    case Organizer = 'organizer';
    case Other = 'other';
}
