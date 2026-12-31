<?php

namespace OpenAI\Testing\Requests;

final readonly class TestRequest
{
    /**
     * @param  array<array-key, mixed>  $args
     */
    public function __construct(private string $resource, private string $method, private array $args) {}

    public function resource(): string
    {
        return $this->resource;
    }

    public function method(): string
    {
        return $this->method;
    }

    /**
     * @return array<array-key, mixed>
     */
    public function args(): array
    {
        return $this->args;
    }
}
