<?php

namespace App\Exceptions;

use RuntimeException;

class LiveSessionConflictException extends RuntimeException
{
    public function __construct(
        public readonly array $sessionData,
        string $message = 'You already have an active live session.'
    ) {
        parent::__construct($message, 409);
    }
}
