<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ModerationDetailsType array{categories: array<int, string>, moderation_stage: 'input'|'output'|'unknown'}
 * @phpstan-type ImageGenerationErrorType array{code: string|null, message: string, param: string|null, type: string, moderation_details?: ModerationDetailsType|null}
 *
 * @implements ResponseContract<ImageGenerationErrorType>
 */
final class OutputImageGenerationToolCallError implements ResponseContract
{
    /**
     * @use ArrayAccessible<ImageGenerationErrorType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  ModerationDetailsType|null  $moderationDetails
     */
    private function __construct(
        public readonly ?string $code,
        public readonly string $message,
        public readonly ?string $param,
        public readonly string $type,
        public readonly ?array $moderationDetails,
    ) {}

    /**
     * @param  ImageGenerationErrorType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'],
            param: $attributes['param'] ?? null,
            type: $attributes['type'],
            moderationDetails: $attributes['moderation_details'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'code' => $this->code,
            'message' => $this->message,
            'param' => $this->param,
            'type' => $this->type,
        ];

        if ($this->moderationDetails !== null) {
            $data['moderation_details'] = $this->moderationDetails;
        }

        return $data;
    }
}
