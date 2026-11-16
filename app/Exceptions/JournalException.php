<?php

namespace App\Exceptions;

use Exception;

// Implementasi Bab 7.6 KF-019, AB-05 & Error Handling Matrix ERR-ACC
class JournalException extends Exception
{
    protected string $errorCode;
    protected int $httpStatusCode;

    public function __construct(string $message, string $errorCode = 'ERR-ACC-01', int $httpStatusCode = 500)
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
