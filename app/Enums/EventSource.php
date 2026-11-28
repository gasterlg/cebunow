<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum EventSource: string
{
    use HasOptions;

    case Editor = 'editor';
    case Submission = 'submission';
    case Organizer = 'organizer';
    case FacebookPage = 'facebook-page';
}
