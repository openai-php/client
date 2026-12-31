<?php

declare(strict_types=1);

namespace OpenAI\Exceptions;

use Exception;
use JsonException;
use Psr\Http\Message\ResponseInterface;

final class UnserializableResponse extends Exception
{
    public function __construct(JsonException $exception, public ResponseInterface $response)
    {
        $message = $exception->getMessage();

        // An error status with a body that is not JSON (an empty 404, a plain text 403, an HTML page of a proxy) says more than the JSON error does.
        if ($response->getStatusCode() >= 400) {
            $message .= " (HTTP {$response->getStatusCode()})";
        }

        parent::__construct($message, 0, $exception);
    }

    /**
     * Returns the HTTP status code, e.g. 413 when a proxy answers with an HTML page.
     */
    public function getStatusCode(): int
    {
        return $this->response->getStatusCode();
    }
}
