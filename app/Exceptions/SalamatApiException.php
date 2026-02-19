<?php

namespace App\Exceptions;

use Exception;

class SalamatApiException extends Exception
{
    public function __construct(
        string     $message,
        public int $statusCode = 400
    )
    {
        parent::__construct($message);
    }
}
