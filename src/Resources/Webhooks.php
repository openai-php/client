<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\WebhookEventTypesContract;
use OpenAI\Contracts\Resources\WebhooksContract;
use OpenAI\Responses\Webhooks\WebhookEndpointDeleteResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointListResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointTestResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointWithSecretResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type WebhookEndpointType from WebhookEndpointResponse
 * @phpstan-import-type WebhookEndpointWithSecretType from WebhookEndpointWithSecretResponse
 * @phpstan-import-type WebhookEndpointListType from WebhookEndpointListResponse
 * @phpstan-import-type WebhookEndpointDeleteType from WebhookEndpointDeleteResponse
 * @phpstan-import-type WebhookEndpointTestType from WebhookEndpointTestResponse
 */
final class Webhooks extends Resource implements WebhooksContract
{
    /**
     * {@inheritDoc}
     */
    public function create(array $parameters): WebhookEndpointWithSecretResponse
    {
        $payload = Payload::create('webhook_endpoints', $parameters);

        /** @var Response<WebhookEndpointWithSecretType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointWithSecretResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function list(array $parameters = []): WebhookEndpointListResponse
    {
        $payload = Payload::list('webhook_endpoints', $parameters);

        /** @var Response<WebhookEndpointListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointListResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function retrieve(string $id): WebhookEndpointResponse
    {
        $payload = Payload::retrieve('webhook_endpoints', $id);

        /** @var Response<WebhookEndpointType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function update(string $id, array $parameters): WebhookEndpointResponse
    {
        $payload = Payload::modify('webhook_endpoints', $id, $parameters);

        /** @var Response<WebhookEndpointType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function delete(string $id): WebhookEndpointDeleteResponse
    {
        $payload = Payload::delete('webhook_endpoints', $id);

        /** @var Response<WebhookEndpointDeleteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointDeleteResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function rotateSecret(string $id, array $parameters = []): WebhookEndpointWithSecretResponse
    {
        // Without parameters the body would be "[]", but the API expects an object. False is the API's own default.
        $payload = Payload::create("webhook_endpoints/$id/rotate_secret", [
            'keep_old_secret_active_for_24_hours' => false,
            ...$parameters,
        ]);

        /** @var Response<WebhookEndpointWithSecretType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointWithSecretResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function test(string $id, array $parameters): WebhookEndpointTestResponse
    {
        $payload = Payload::create("webhook_endpoints/$id/test", $parameters);

        /** @var Response<WebhookEndpointTestType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEndpointTestResponse::from($response->data(), $response->meta()));
    }

    /**
     * {@inheritDoc}
     */
    public function eventTypes(): WebhookEventTypesContract
    {
        return new WebhookEventTypes($this->transporter, $this->events);
    }
}
