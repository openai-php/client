<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\WebhookEventTypesContract;
use OpenAI\Contracts\Resources\WebhooksContract;
use OpenAI\Resources\Webhooks;
use OpenAI\Responses\Webhooks\WebhookEndpointDeleteResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointListResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointTestResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointWithSecretResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class WebhooksTestResource implements WebhooksContract
{
    use Testable;

    public function resource(): string
    {
        return Webhooks::class;
    }

    public function create(array $parameters): WebhookEndpointWithSecretResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function list(array $parameters = []): WebhookEndpointListResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function retrieve(string $id): WebhookEndpointResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function update(string $id, array $parameters): WebhookEndpointResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function delete(string $id): WebhookEndpointDeleteResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function rotateSecret(string $id, array $parameters = []): WebhookEndpointWithSecretResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function test(string $id, array $parameters): WebhookEndpointTestResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function eventTypes(): WebhookEventTypesContract
    {
        return new WebhookEventTypesTestResource($this->fake);
    }
}
