<?php

namespace App\Exceptions;

use App\Support\ApiErrorCode;
use Exception;

class ApiException extends Exception
{
    public function __construct(
        public readonly ApiErrorCode $errorCode,
        public readonly int $status,
        string $message = '',
        public readonly array $errors = [],
    ) {
        parent::__construct(
            $message !== '' ? $message : $errorCode->value
        );
    }

    public static function make(ApiErrorCode $code, string $message = '', array $errors = []): self
    {
        return new self(
            errorCode: $code,
            status: $code->status(),
            message: $message,
            errors: $errors
        );
    }
}
