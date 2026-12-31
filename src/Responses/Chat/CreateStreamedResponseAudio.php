<?php

declare(strict_types=1);

namespace OpenAI\Responses\Chat;

/**
 * @phpstan-type CreateStreamedResponseAudioType array{id?: string, data?: string, transcript?: string, expires_at?: int}
 */
final readonly class CreateStreamedResponseAudio
{
    private function __construct(
        public ?string $id,
        public ?string $data,
        public ?string $transcript,
        public ?int $expiresAt,
    ) {}

    /**
     * @param  CreateStreamedResponseAudioType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'] ?? null,
            data: $attributes['data'] ?? null,
            transcript: $attributes['transcript'] ?? null,
            expiresAt: $attributes['expires_at'] ?? null,
        );
    }

    /**
     * @return CreateStreamedResponseAudioType
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'data' => $this->data,
            'transcript' => $this->transcript,
            'expires_at' => $this->expiresAt,
        ], fn (string|int|null $value): bool => ! is_null($value));
    }
}
