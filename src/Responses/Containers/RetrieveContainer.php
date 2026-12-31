<?php

declare(strict_types=1);

namespace OpenAI\Responses\Containers;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Containers\Objects\ExpiresAfter;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ExpiresAfterType from ExpiresAfter
 *
 * @phpstan-type RetrieveContainerType array{id: string, object: 'container', created_at: int, status: string, expires_after: ExpiresAfterType, last_active_at: int, name: string, memory_limit?: '1g'|'4g'|'16g'|'64g', network_policy?: array{type: 'allowlist'|'disabled', allowed_domains?: array<int, string>}}
 *
 * @implements ResponseContract<RetrieveContainerType>
 */
final class RetrieveContainer implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<RetrieveContainerType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  'container'  $object
     * @param  '1g'|'4g'|'16g'|'64g'|null  $memoryLimit
     * @param  array{type: 'allowlist'|'disabled', allowed_domains?: array<int, string>}|null  $networkPolicy
     */
    private function __construct(
        public readonly string $id,
        public readonly string $object,
        public readonly int $createdAt,
        public readonly string $status,
        public readonly ExpiresAfter $expiresAfter,
        public readonly int $lastActiveAt,
        public readonly string $name,
        public readonly ?string $memoryLimit,
        public readonly ?array $networkPolicy,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  RetrieveContainerType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            id: $attributes['id'],
            object: $attributes['object'],
            createdAt: $attributes['created_at'],
            status: $attributes['status'],
            expiresAfter: ExpiresAfter::from($attributes['expires_after']),
            lastActiveAt: $attributes['last_active_at'],
            name: $attributes['name'],
            memoryLimit: $attributes['memory_limit'] ?? null,
            networkPolicy: $attributes['network_policy'] ?? null,
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'object' => $this->object,
            'created_at' => $this->createdAt,
            'status' => $this->status,
            'expires_after' => $this->expiresAfter->toArray(),
            'last_active_at' => $this->lastActiveAt,
            'name' => $this->name,
        ];

        if ($this->memoryLimit !== null) {
            $data['memory_limit'] = $this->memoryLimit;
        }

        if ($this->networkPolicy !== null) {
            $data['network_policy'] = $this->networkPolicy;
        }

        return $data;
    }
}
