<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Webhooks\WebhookEndpointDeleteResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointListResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointTestResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointWithSecretResponse;

interface WebhooksContract
{
    /**
     * Create a webhook endpoint. The signing secret is only returned here and by `rotateSecret`.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): WebhookEndpointWithSecretResponse;

    /**
     * List the webhook endpoints of the current project, newest first.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(array $parameters = []): WebhookEndpointListResponse;

    /**
     * Retrieve a webhook endpoint by its ID.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/retrieve
     */
    public function retrieve(string $id): WebhookEndpointResponse;

    /**
     * Update the name, the URL or the event types of a webhook endpoint.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $id, array $parameters): WebhookEndpointResponse;

    /**
     * Delete a webhook endpoint by its ID.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/delete
     */
    public function delete(string $id): WebhookEndpointDeleteResponse;

    /**
     * Replace the signing secret of a webhook endpoint. The old secret stops working at once, unless
     * `keep_old_secret_active_for_24_hours` is true.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/rotate_secret
     *
     * @param  array<string, mixed>  $parameters
     */
    public function rotateSecret(string $id, array $parameters = []): WebhookEndpointWithSecretResponse;

    /**
     * Send a sample event to a webhook endpoint.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/test
     *
     * @param  array<string, mixed>  $parameters
     */
    public function test(string $id, array $parameters): WebhookEndpointTestResponse;

    /**
     * List the event types that the current project can use.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/subresources/event_types
     */
    public function eventTypes(): WebhookEventTypesContract;
}
