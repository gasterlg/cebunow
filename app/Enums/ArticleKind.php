<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ArticleKind: string
{
    use HasOptions;

    case Guide = 'guide';
    case Review = 'review';
    case Roundup = 'roundup';
    case Explainer = 'explainer';
    case Itinerary = 'itinerary';
    case Trip = 'trip';
}
