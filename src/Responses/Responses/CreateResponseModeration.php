<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Moderations\ModerationError;
use OpenAI\Responses\Moderations\ModerationResult;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ModerationErrorType from ModerationError
 * @phpstan-import-type ModerationResultType from ModerationResult
 *
 * @phpstan-type ModerationType array{input: ModerationResultType|ModerationErrorType, output: ModerationResultType|ModerationErrorType}
 *
 * @implements ResponseContract<ModerationType>
 */
final class CreateResponseModeration implements ResponseContract
{
    /**
     * @use ArrayAccessible<ModerationType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly ModerationResult|ModerationError $input,
        public readonly ModerationResult|ModerationError $output,
    ) {}

    /**
     * @param  ModerationType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            input: $attributes['input']['type'] === 'error'
                ? ModerationError::from($attributes['input'])
                : ModerationResult::from($attributes['input']),
            output: $attributes['output']['type'] === 'error'
                ? ModerationError::from($attributes['output'])
                : ModerationResult::from($attributes['output']),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'input' => $this->input->toArray(),
            'output' => $this->output->toArray(),
        ];
    }
}
