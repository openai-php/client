<?php

declare(strict_types=1);

namespace OpenAI\Responses\Webhooks;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type WebhookEndpointTestType array{object: 'webhook_endpoint.test', webhook_endpoint_id: string, event_type: string, status_code: int, success: bool}
 *
 * @implements ResponseContract<WebhookEndpointTestType>
 */
final class WebhookEndpointTestResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<WebhookEndpointTestType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  'webhook_endpoint.test'  $object
     * @param  int  $statusCode  The HTTP status code that your endpoint answered with.
     * @param  bool  $success  Whether the test request was completed. It is true even if your endpoint answered with an error.
     */
    private function __construct(
        public readonly string $object,
        public readonly string $webhookEndpointId,
        public readonly string $eventType,
        public readonly int $statusCode,
        public readonly bool $success,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  WebhookEndpointTestType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            object: $attributes['object'],
            webhookEndpointId: $attributes['webhook_endpoint_id'],
            eventType: $attributes['event_type'],
            statusCode: $attributes['status_code'],
            success: $attributes['success'],
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'webhook_endpoint_id' => $this->webhookEndpointId,
            'event_type' => $this->eventType,
            'status_code' => $this->statusCode,
            'success' => $this->success,
        ];
    }
}
