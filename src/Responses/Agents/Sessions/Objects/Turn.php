<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions\Objects;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\CreateResponseUsage;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type UsageType from CreateResponseUsage
 *
 * @phpstan-type TurnErrorType array{code: string, message: string}
 * @phpstan-type TurnType array{id: string, object: 'agent.session.turn', agent_id: string, session_id: string, subagent_id: string|null, status: string, created_at: int, started_at: int|null, completed_at: int|null, error: TurnErrorType|null, usage: UsageType|null, prompt_cache_options?: array{ttl: string}|null}
 *
 * @implements ResponseContract<TurnType>
 */
final class Turn implements ResponseContract
{
    /**
     * @use ArrayAccessible<TurnType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'agent.session.turn'  $object
     * @param  TurnErrorType|null  $error
     * @param  array{ttl: string}|null  $promptCacheOptions
     */
    private function __construct(
        public readonly string $id,
        public readonly string $object,
        public readonly string $agentId,
        public readonly string $sessionId,
        public readonly ?string $subagentId,
        public readonly string $status,
        public readonly int $createdAt,
        public readonly ?int $startedAt,
        public readonly ?int $completedAt,
        public readonly ?array $error,
        public readonly ?CreateResponseUsage $usage,
        public readonly ?array $promptCacheOptions,
        private readonly bool $hasPromptCacheOptions,
    ) {}

    /**
     * @param  TurnType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            object: $attributes['object'],
            agentId: $attributes['agent_id'],
            sessionId: $attributes['session_id'],
            subagentId: $attributes['subagent_id'],
            status: $attributes['status'],
            createdAt: $attributes['created_at'],
            startedAt: $attributes['started_at'],
            completedAt: $attributes['completed_at'],
            error: $attributes['error'],
            usage: isset($attributes['usage']) ? CreateResponseUsage::from($attributes['usage']) : null,
            promptCacheOptions: $attributes['prompt_cache_options'] ?? null,
            hasPromptCacheOptions: array_key_exists('prompt_cache_options', $attributes),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $attributes = [
            'id' => $this->id,
            'object' => $this->object,
            'agent_id' => $this->agentId,
            'session_id' => $this->sessionId,
            'subagent_id' => $this->subagentId,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'started_at' => $this->startedAt,
            'completed_at' => $this->completedAt,
            'error' => $this->error,
            'usage' => $this->usage?->toArray(),
        ];

        if ($this->hasPromptCacheOptions) {
            $attributes['prompt_cache_options'] = $this->promptCacheOptions;
        }

        return $attributes;
    }
}
