<?php

declare(strict_types=1);

namespace OpenAI\Responses\Chat;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\FakeableForStreamedResponse;

/**
 * @phpstan-import-type ModerationType from CreateResponseModeration
 *
 * @implements ResponseContract<array{id?: string, object?: string, created?: int, model?: string, system_fingerprint?: string, service_tier?: string|null, choices: array<int, array{index: int, delta: array{role?: string, content?: string}|array{role?: string, content: null, function_call: array{name?: string, arguments?: string}}, finish_reason: string|null}>, usage?: array{prompt_tokens: int, completion_tokens: int|null, total_tokens: int}, moderation?: ModerationType|null}>
 */
final class CreateStreamedResponse implements ResponseContract
{
    /**
     * @use ArrayAccessible<array{id?: string, object?: string, created?: int, model?: string, system_fingerprint?: string, service_tier?: string|null, choices: array<int, array{index: int, delta: array{role?: string, content?: string}|array{role?: string, content: null, function_call: array{name?: string, arguments?: string}}, finish_reason: string|null}>, usage?: array{prompt_tokens: int, completion_tokens: int|null, total_tokens: int}, moderation?: ModerationType|null}>
     */
    use ArrayAccessible;

    use FakeableForStreamedResponse;

    /**
     * @param  array<int, CreateStreamedResponseChoice>  $choices
     */
    private function __construct(
        public readonly ?string $id,
        public readonly ?string $object,
        public readonly ?int $created,
        public readonly ?string $model,
        public readonly ?string $systemFingerprint,
        public readonly ?string $serviceTier,
        public readonly array $choices,
        public readonly ?CreateResponseUsage $usage,
        public readonly ?CreateResponseModeration $moderation,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  array{id?: string, object?: string, created?: int, model?: string, system_fingerprint?: string, service_tier?: string|null, choices?: array<int, array{index: int, delta: array{role?: string, content?: string}, finish_reason: string|null}>, usage?: array{prompt_tokens: int, completion_tokens: int|null, total_tokens: int}, moderation?: ModerationType|null}  $attributes
     */
    public static function from(array $attributes): self
    {
        $choices = array_map(CreateStreamedResponseChoice::from(...), $attributes['choices'] ?? []);

        return new self(
            $attributes['id'] ?? null,
            $attributes['object'] ?? null,
            $attributes['created'] ?? null,
            $attributes['model'] ?? null,
            $attributes['system_fingerprint'] ?? null,
            $attributes['service_tier'] ?? null,
            $choices,
            isset($attributes['usage']) ? CreateResponseUsage::from($attributes['usage']) : null,
            isset($attributes['moderation']) ? CreateResponseModeration::from($attributes['moderation']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'object' => $this->object,
            'created' => $this->created,
            'model' => $this->model,
            'system_fingerprint' => $this->systemFingerprint,
            'service_tier' => $this->serviceTier,
            'choices' => array_map(
                static fn (CreateStreamedResponseChoice $result): array => $result->toArray(),
                $this->choices,
            ),
            'usage' => $this->usage?->toArray(),
            'moderation' => $this->moderation?->toArray(),
        ], fn (mixed $value): bool => ! is_null($value));
    }
}
