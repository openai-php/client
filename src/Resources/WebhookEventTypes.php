<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\WebhookEventTypesContract;
use OpenAI\Responses\Webhooks\EventTypes\WebhookEventTypeListResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type WebhookEventTypeListType from WebhookEventTypeListResponse
 */
final class WebhookEventTypes extends Resource implements WebhookEventTypesContract
{
    /**
     * {@inheritDoc}
     */
    public function list(): WebhookEventTypeListResponse
    {
        $payload = Payload::list('webhook_event_types');

        /** @var Response<WebhookEventTypeListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, WebhookEventTypeListResponse::from($response->data(), $response->meta()));
    }
}
