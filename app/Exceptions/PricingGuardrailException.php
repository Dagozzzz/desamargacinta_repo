<?php

namespace App\Exceptions;

use Exception;

// Implementasi Bab 7.2 KF-007, KF-008 & Error Handling Matrix ERR-GRD
class PricingGuardrailException extends Exception
{
    protected string $errorCode;
    protected int $httpStatusCode;
    protected array $payload;

    public function __construct(string $message, string $errorCode = 'ERR-GRD-01', int $httpStatusCode = 409, array $payload = [])
    {
        parent::__construct($message, $httpStatusCode);
        $this->errorCode = $errorCode;
        $this->httpStatusCode = $httpStatusCode;
        $this->payload = $payload;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }
}
