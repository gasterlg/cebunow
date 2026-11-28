<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class PublishBlocked extends ValidationException
{
    /** @param list<string> $problems */
    public static function because(array $problems): self
    {
        return self::withMessages(['status' => $problems]);
    }
}
