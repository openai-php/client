<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\Format\JsonSchemaFormat;
use OpenAI\Responses\Responses\Format\TextFormat;

/**
 * @phpstan-import-type TextFormatType from TextFormat
 *
 * @phpstan-type OutputConfigurationUpdateTextType array{format: TextFormatType|array{type: 'json_schema', name: string, schema: array<string, mixed>, description?: string|null, strict?: bool|null}}
 *
 * @implements ResponseContract<OutputConfigurationUpdateTextType>
 */
final readonly class OutputConfigurationUpdateText implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateTextType>
     */
    use ArrayAccessible;

    private function __construct(
        public TextFormat|JsonSchemaFormat $format,
    ) {}

    /**
     * @param  OutputConfigurationUpdateTextType  $attributes
     */
    public static function from(array $attributes): self
    {
        $format = $attributes['format'];

        return new self(match ($format['type']) {
            'text' => TextFormat::from($format),
            'json_schema' => JsonSchemaFormat::from([
                ...$format,
                'description' => $format['description'] ?? null,
                'strict' => $format['strict'] ?? null,
            ]),
        });
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'format' => array_filter($this->format->toArray(), static fn (mixed $value): bool => $value !== null),
        ];
    }
}
