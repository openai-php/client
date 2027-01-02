<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type OutputConfigurationUpdateReasoningPersistentType from OutputConfigurationUpdateReasoningPersistent
 *
 * @phpstan-type OutputConfigurationUpdateReasoningExperimentalType array{persistent: OutputConfigurationUpdateReasoningPersistentType}
 *
 * @implements ResponseContract<OutputConfigurationUpdateReasoningExperimentalType>
 */
final readonly class OutputConfigurationUpdateReasoningExperimental implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateReasoningExperimentalType>
     */
    use ArrayAccessible;

    private function __construct(
        public OutputConfigurationUpdateReasoningPersistent $persistent,
    ) {}

    /**
     * @param  OutputConfigurationUpdateReasoningExperimentalType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            persistent: OutputConfigurationUpdateReasoningPersistent::from($attributes['persistent']),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'persistent' => $this->persistent->toArray(),
        ];
    }
}
