<?php

declare(strict_types=1);

namespace OpenAI\Responses\Images;

final readonly class ImageResponseUsage
{
    private function __construct(
        public int $totalTokens,
        public ?int $inputTokens,
        public ?int $outputTokens,
        public ?ImageResponseUsageInputTokensDetails $inputTokensDetails,
        public ?ImageResponseUsageOutputTokensDetails $outputTokensDetails = null,
    ) {}

    /**
     * @param  array{total_tokens: int, input_tokens?: int|null, output_tokens?: int|null, input_tokens_details?: array{text_tokens: int, image_tokens: int}|null, output_tokens_details?: array{text_tokens: int, image_tokens: int}}  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            totalTokens: $attributes['total_tokens'],
            inputTokens: $attributes['input_tokens'] ?? null,
            outputTokens: $attributes['output_tokens'] ?? null,
            inputTokensDetails: isset($attributes['input_tokens_details'])
                ? ImageResponseUsageInputTokensDetails::from($attributes['input_tokens_details'])
                : null,
            outputTokensDetails: isset($attributes['output_tokens_details'])
                ? ImageResponseUsageOutputTokensDetails::from($attributes['output_tokens_details'])
                : null,
        );
    }

    /**
     * @return array{total_tokens: int, input_tokens: int|null, output_tokens: int|null, input_tokens_details: array{text_tokens: int, image_tokens: int}|null, output_tokens_details?: array{text_tokens: int, image_tokens: int}}
     */
    public function toArray(): array
    {
        $result = [
            'total_tokens' => $this->totalTokens,
            'input_tokens' => $this->inputTokens,
            'output_tokens' => $this->outputTokens,
            'input_tokens_details' => $this->inputTokensDetails?->toArray(),
        ];

        if ($this->outputTokensDetails instanceof ImageResponseUsageOutputTokensDetails) {
            $result['output_tokens_details'] = $this->outputTokensDetails->toArray();
        }

        return $result;
    }
}
