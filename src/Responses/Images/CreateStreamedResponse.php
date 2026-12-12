<?php

declare(strict_types=1);

namespace OpenAI\Responses\Images;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Exceptions\UnknownEventException;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Images\Streaming\Error;
use OpenAI\Responses\Images\Streaming\ImageGenerationCompleted;
use OpenAI\Responses\Images\Streaming\ImageGenerationPartialImage;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\FakeableForStreamedResponse;

/**
 * @phpstan-type CreateStreamedResponseType array{event: string, data: array<string, mixed>}
 *
 * @implements ResponseContract<CreateStreamedResponseType>
 */
final class CreateStreamedResponse implements ResponseContract
{
    /**
     * @use ArrayAccessible<CreateStreamedResponseType>
     */
    use ArrayAccessible;

    use FakeableForStreamedResponse;

    private function __construct(
        public readonly string $event,
        public readonly ImageGenerationPartialImage|ImageGenerationCompleted|Error $response,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function from(array $attributes): self
    {
        $event = $attributes['type'] ?? throw new UnknownEventException('Missing event type in streamed response');

        if (! is_string($event)) {
            throw new UnknownEventException('Invalid event type in streamed response');
        }

        /** @var MetaInformation $meta */
        $meta = $attributes['__meta'];
        unset($attributes['__meta']);

        $response = match ($event) {
            'image_generation.partial_image' => ImageGenerationPartialImage::from($attributes, $meta), // @phpstan-ignore argument.type
            'image_generation.completed' => ImageGenerationCompleted::from($attributes, $meta), // @phpstan-ignore argument.type
            'error' => Error::from($attributes, $meta), // @phpstan-ignore argument.type
            default => throw new UnknownEventException('Unknown Images streaming event: '.$event),
        };

        return new self(
            event: $event,
            response: $response,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'event' => $this->event,
            'data' => $this->response->toArray(),
        ];
    }
}
