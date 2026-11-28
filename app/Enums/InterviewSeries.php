<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum InterviewSeries: string
{
    use HasOptions;

    case BuildersOfCebu = 'builders-of-cebu';
    case Restaurateurs = 'restaurateurs';
    case Hoteliers = 'hoteliers';
    case Developers = 'developers';
    case Founders = 'founders';
}
