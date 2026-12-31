<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Input;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ContentInputAudioFormatType array{type: string, sample_rate?: int}
 *
 * @implements ResponseContract<ContentInputAudioFormatType>
 */
final class InputMessageContentInputAudioFormat implements ResponseContract
{
    /**
     * @use ArrayAccessible<ContentInputAudioFormatType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly string $type,
        public readonly ?int $sampleRate,
    ) {}

    /**
     * @param  ContentInputAudioFormatType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            sampleRate: $attributes['sample_rate'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
        ];

        if ($this->sampleRate !== null) {
            $data['sample_rate'] = $this->sampleRate;
        }

        return $data;
    }
}
