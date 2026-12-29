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
 * @phpstan-type WebhookEndpointType array{id: string, object: 'webhook_endpoint', created_at: int, name: string, url: string, event_types: array<int, string>, signing_secret_hint: string|null, updated_at?: int|null}
 *
 * @implements ResponseContract<WebhookEndpointType>
 */
final class WebhookEndpointResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<WebhookEndpointType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  'webhook_endpoint'  $object
     * @param  array<int, string>  $eventTypes
     */
    private function __construct(
        public readonly string $id,
        public readonly string $object,
        public readonly int $createdAt,
        public readonly string $name,
        public readonly string $url,
        public readonly array $eventTypes,
        public readonly ?string $signingSecretHint,
        public readonly ?int $updatedAt,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  WebhookEndpointType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            id: $attributes['id'],
            object: $attributes['object'],
            createdAt: $attributes['created_at'],
            name: $attributes['name'],
            url: $attributes['url'],
            eventTypes: $attributes['event_types'],
            signingSecretHint: $attributes['signing_secret_hint'] ?? null,
            updatedAt: $attributes['updated_at'] ?? null,
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'object' => $this->object,
            'created_at' => $this->createdAt,
            'name' => $this->name,
            'url' => $this->url,
            'event_types' => $this->eventTypes,
            'signing_secret_hint' => $this->signingSecretHint,
            'updated_at' => $this->updatedAt,
        ];
    }
}
