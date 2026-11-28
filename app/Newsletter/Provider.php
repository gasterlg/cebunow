<?php

namespace App\Newsletter;

/** Swappable email-service-provider contract (spec §16.6). */
interface Provider
{
    public function subscribe(string $email, string $list): void;

    public function unsubscribe(string $email, string $list): void;
}
