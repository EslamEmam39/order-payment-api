<?php

namespace App\Exceptions;

use Exception;

abstract class ApiException extends Exception
{
    public function __construct(
        string $message,
        protected int $statusCode,
        protected array $errors = [],
    ) {
        parent::__construct($message);
    }

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
