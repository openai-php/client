<?php

declare(strict_types=1);

namespace OpenAI\Responses\Chat;

/**
 * @phpstan-import-type CreateStreamedResponseAudioType from CreateStreamedResponseAudio
 */
final readonly class CreateStreamedResponseDelta
{
    /**
     * @param  array<int, CreateStreamedResponseToolCall>  $toolCalls
     */
    private function __construct(
        public ?string $role,
        public ?string $content,
        public ?string $reasoningContent,
        public array $toolCalls,
        public ?CreateStreamedResponseFunctionCall $functionCall,
        public ?string $refusal = null,
        public ?CreateStreamedResponseAudio $audio = null,
    ) {}

    /**
     * @param  array{role?: string, content?: string, reasoning?: string, reasoning_content?: string, refusal?: ?string, function_call?: array{name?: ?string, arguments?: ?string}, tool_calls?: array<int, array{id?: string, type?: string, function: array{name?: string, arguments: string}}>, audio?: CreateStreamedResponseAudioType}  $attributes
     */
    public static function from(array $attributes): self
    {
        $toolCalls = array_map(fn (array $result): CreateStreamedResponseToolCall => CreateStreamedResponseToolCall::from(
            $result
        ), $attributes['tool_calls'] ?? []);

        return new self(
            $attributes['role'] ?? null,
            $attributes['content'] ?? null,
            $attributes['reasoning'] ?? $attributes['reasoning_content'] ?? null,
            $toolCalls,
            isset($attributes['function_call']) ? CreateStreamedResponseFunctionCall::from($attributes['function_call']) : null,
            $attributes['refusal'] ?? null,
            isset($attributes['audio']) ? CreateStreamedResponseAudio::from($attributes['audio']) : null,
        );
    }

    /**
     * @return array{role?: string, content?: string, reasoning?: string, refusal?: string, audio?: CreateStreamedResponseAudioType}|array{role?: string, content: null, function_call: array{name?: string, arguments?: string}}
     */
    public function toArray(): array
    {
        $data = array_filter([
            'role' => $this->role,
            'content' => $this->content,
            'reasoning' => $this->reasoningContent,
            'refusal' => $this->refusal,
        ], fn (?string $value): bool => ! is_null($value));

        if ($this->functionCall instanceof CreateStreamedResponseFunctionCall) {
            $data['content'] = null;
            $data['function_call'] = $this->functionCall->toArray();
        }

        if ($this->toolCalls !== []) {
            $data['tool_calls'] = array_map(fn (CreateStreamedResponseToolCall $toolCall): array => $toolCall->toArray(), $this->toolCalls);
        }

        if ($this->audio instanceof CreateStreamedResponseAudio) {
            $data['audio'] = $this->audio->toArray();
        }

        return $data;
    }
}
