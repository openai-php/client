<?php

declare(strict_types=1);

namespace OpenAI\Exceptions;

use Exception;
use Psr\Http\Client\ClientExceptionInterface;
use RuntimeException;

final class TransporterException extends Exception
{
    /**
     * Creates a new Exception instance.
     */
    public function __construct(ClientExceptionInterface|RuntimeException $exception)
    {
        parent::__construct($exception->getMessage(), 0, $exception);
    }
}
