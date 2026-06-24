<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * HttpException
 *
 * A generic HTTP exception that carries an HTTP status code.
 */
class HttpException extends \RuntimeException
{
    public function __construct(
        string $message,
        private int $statusCode = 500,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
