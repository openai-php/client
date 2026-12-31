<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ToolUsageImageGenTokensDetailsType from CreateResponseToolUsageImageGenTokensDetails
 * @phpstan-import-type ToolUsageImageGenCachedTokensDetailsType from CreateResponseToolUsageImageGenCachedTokensDetails
 *
 * @phpstan-type ToolUsageImageGenType array{input_tokens: int, input_tokens_details: ToolUsageImageGenTokensDetailsType, output_tokens: int, total_tokens: int, cached_tokens?: int|null, cached_tokens_details?: ToolUsageImageGenCachedTokensDetailsType|null, output_tokens_details?: ToolUsageImageGenTokensDetailsType|null}
 *
 * @implements ResponseContract<ToolUsageImageGenType>
 */
final class CreateResponseToolUsageImageGen implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageImageGenType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $inputTokens,
        public readonly CreateResponseToolUsageImageGenTokensDetails $inputTokensDetails,
        public readonly int $outputTokens,
        public readonly int $totalTokens,
        public readonly ?int $cachedTokens = null,
        public readonly ?CreateResponseToolUsageImageGenCachedTokensDetails $cachedTokensDetails = null,
        public readonly ?CreateResponseToolUsageImageGenTokensDetails $outputTokensDetails = null,
    ) {}

    /**
     * @param  ToolUsageImageGenType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            inputTokens: $attributes['input_tokens'],
            inputTokensDetails: CreateResponseToolUsageImageGenTokensDetails::from($attributes['input_tokens_details']),
            outputTokens: $attributes['output_tokens'],
            totalTokens: $attributes['total_tokens'],
            cachedTokens: $attributes['cached_tokens'] ?? null,
            cachedTokensDetails: isset($attributes['cached_tokens_details'])
                ? CreateResponseToolUsageImageGenCachedTokensDetails::from($attributes['cached_tokens_details'])
                : null,
            outputTokensDetails: isset($attributes['output_tokens_details'])
                ? CreateResponseToolUsageImageGenTokensDetails::from($attributes['output_tokens_details'])
                : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'input_tokens' => $this->inputTokens,
            'input_tokens_details' => $this->inputTokensDetails->toArray(),
            'output_tokens' => $this->outputTokens,
            'total_tokens' => $this->totalTokens,
        ];

        if ($this->cachedTokens !== null) {
            $data['cached_tokens'] = $this->cachedTokens;
        }

        if ($this->cachedTokensDetails instanceof CreateResponseToolUsageImageGenCachedTokensDetails) {
            $data['cached_tokens_details'] = $this->cachedTokensDetails->toArray();
        }

        if ($this->outputTokensDetails instanceof CreateResponseToolUsageImageGenTokensDetails) {
            $data['output_tokens_details'] = $this->outputTokensDetails->toArray();
        }

        return $data;
    }
}
