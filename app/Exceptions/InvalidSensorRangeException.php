<?php

namespace App\Exceptions;

use DomainException;

class InvalidSensorRangeException extends DomainException
{
    public function __construct(string $message = 'Nilai sensor pH atau PPM di luar batas wajar.')
    {
        parent::__construct($message);
    }
}