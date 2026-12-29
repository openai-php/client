<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\UsageContract;
use OpenAI\Resources\Usage;
use OpenAI\Responses\Usage\UsageResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class UsageTestResource implements UsageContract
{
    use Testable;

    public function resource(): string
    {
        return Usage::class;
    }

    public function completions(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function decisions(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function embeddings(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function moderations(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function images(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function audioSpeeches(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function audioTranscriptions(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function vectorStores(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function codeInterpreterSessions(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function fileSearchCalls(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function webSearchCalls(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function costs(array $parameters): UsageResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }
}
