<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type OutputConfigurationUpdateToolReferenceType array{type: string, name?: string|null, namespace?: string|null, server_label?: string|null}
 *
 * @implements ResponseContract<OutputConfigurationUpdateToolReferenceType>
 */
final class OutputConfigurationUpdateToolReference implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateToolReferenceType>
     */
    use ArrayAccessible;

    private function __construct(
        public readonly string $type,
        public readonly ?string $name,
        public readonly ?string $namespace,
        public readonly ?string $serverLabel,
    ) {}

    /**
     * @param  OutputConfigurationUpdateToolReferenceType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            name: $attributes['name'] ?? null,
            namespace: $attributes['namespace'] ?? null,
            serverLabel: $attributes['server_label'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
        ];

        if ($this->name !== null) {
            $data['name'] = $this->name;
        }

        if ($this->namespace !== null) {
            $data['namespace'] = $this->namespace;
        }

        if ($this->serverLabel !== null) {
            $data['server_label'] = $this->serverLabel;
        }

        return $data;
    }
}
