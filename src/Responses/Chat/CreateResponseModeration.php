<?php

declare(strict_types=1);

namespace OpenAI\Responses\Chat;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Moderations\ModerationError;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ModerationErrorType from ModerationError
 * @phpstan-import-type ModerationResultsType from CreateResponseModerationResults
 *
 * @phpstan-type ModerationType array{input: ModerationResultsType|ModerationErrorType, output: ModerationResultsType|ModerationErrorType}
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
        public readonly CreateResponseModerationResults|ModerationError $input,
        public readonly CreateResponseModerationResults|ModerationError $output,
    ) {}

    /**
     * @param  ModerationType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            input: $attributes['input']['type'] === 'error'
                ? ModerationError::from($attributes['input'])
                : CreateResponseModerationResults::from($attributes['input']),
            output: $attributes['output']['type'] === 'error'
                ? ModerationError::from($attributes['output'])
                : CreateResponseModerationResults::from($attributes['output']),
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
