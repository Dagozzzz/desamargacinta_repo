<?php

namespace App\Exceptions;

use Exception;

// Implementasi Bab 7.3 KF-009..KF-012, AK-04 & Error Handling Matrix ERR-POS / ERR-OFF
class SalesTransactionException extends Exception
{
    protected string $errorCode;
    protected int $httpStatusCode;

    public function __construct(string $message, string $errorCode = 'ERR-POS-01', int $httpStatusCode = 422)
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
