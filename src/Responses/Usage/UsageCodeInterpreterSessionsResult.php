<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageCodeInterpreterSessionsResultType array{object: 'organization.usage.code_interpreter_sessions.result', num_sessions: int, project_id?: string|null}
 *
 * @implements ResponseContract<UsageCodeInterpreterSessionsResultType>
 */
final class UsageCodeInterpreterSessionsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageCodeInterpreterSessionsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.code_interpreter_sessions.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $numSessions,
        public readonly ?string $projectId,
    ) {}

    /**
     * @param  UsageCodeInterpreterSessionsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            numSessions: $attributes['num_sessions'],
            projectId: $attributes['project_id'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'num_sessions' => $this->numSessions,
            'project_id' => $this->projectId,
        ];
    }
}
