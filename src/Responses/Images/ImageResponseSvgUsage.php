<?php

declare(strict_types=1);

namespace OpenAI\Responses\Images;

/**
 * @phpstan-type ImageResponseSvgUsageType array{model: string, input_tokens: int, output_tokens: int, total_tokens: int, reasoning_tokens: int}
 */
final readonly class ImageResponseSvgUsage
{
    private function __construct(
        public string $model,
        public int $inputTokens,
        public int $outputTokens,
        public int $totalTokens,
        public int $reasoningTokens,
    ) {}

    /**
     * @param  ImageResponseSvgUsageType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            model: $attributes['model'],
            inputTokens: $attributes['input_tokens'],
            outputTokens: $attributes['output_tokens'],
            totalTokens: $attributes['total_tokens'],
            reasoningTokens: $attributes['reasoning_tokens'],
        );
    }

    /**
     * @return ImageResponseSvgUsageType
     */
    public function toArray(): array
    {
        return [
            'model' => $this->model,
            'input_tokens' => $this->inputTokens,
            'output_tokens' => $this->outputTokens,
            'total_tokens' => $this->totalTokens,
            'reasoning_tokens' => $this->reasoningTokens,
        ];
    }
}
