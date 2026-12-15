<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientNutrientException extends RuntimeException
{
    public function __construct(string $message = 'Stok nutrisi AB Mix tidak mencukupi.')
    {
        parent::__construct($message);
    }
}