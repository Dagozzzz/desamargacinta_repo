<?php

namespace App\Exceptions;

use Exception;

// Implementasi Bab 7.1 KF-005 & Error Handling Matrix ERR-HPP
class HppCalculationException extends Exception
{
    protected string $errorCode;
    protected int $httpStatusCode;

    public function __construct(string $message, string $errorCode = 'ERR-HPP-01', int $httpStatusCode = 422)
    {
        parent::__construct($message, $httpStatusCode);
        $this->errorCode = $errorCode;
        $this->httpStatusCode = $httpStatusCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }
}
