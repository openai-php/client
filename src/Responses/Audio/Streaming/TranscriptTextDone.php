<?php

declare(strict_types=1);

namespace OpenAI\Responses\Audio\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Audio\TranscriptionResponseUsage;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type LogprobsType from Logprobs
 * @phpstan-import-type TranscriptionResponseUsageType from TranscriptionResponseUsage
 *
 * @phpstan-type TranscriptTextDoneType array{logprobs?: array<int, LogprobsType>|null, text: string, languages?: array<int, array{code: string}>, usage?: TranscriptionResponseUsageType}
 *
 * @implements ResponseContract<TranscriptTextDoneType>
 */
final class TranscriptTextDone implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<TranscriptTextDoneType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<int, Logprobs>|null  $logprobs
     * @param  array<int, array{code: string}>|null  $languages
     */
    private function __construct(
        public readonly ?array $logprobs,
        public readonly string $text,
        public readonly ?array $languages,
        public readonly ?TranscriptionResponseUsage $usage,
        public readonly MetaInformation $meta,
    ) {}

    /**
     * @param  TranscriptTextDoneType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        if (isset($attributes['logprobs'])) {
            $logprobs = array_map(
                fn (array $logprob): Logprobs => Logprobs::from($logprob, $meta),
                $attributes['logprobs']
            );
        }

        return new self(
            logprobs: $logprobs ?? null,
            text: $attributes['text'],
            languages: $attributes['languages'] ?? null,
            usage: isset($attributes['usage']) ? TranscriptionResponseUsage::from($attributes['usage']) : null,
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'logprobs' => $this->logprobs ? array_map(
                fn (Logprobs $logprob): array => $logprob->toArray(),
                $this->logprobs
            ) : null,
            'text' => $this->text,
        ];

        if ($this->languages !== null) {
            $data['languages'] = $this->languages;
        }

        if ($this->usage instanceof TranscriptionResponseUsage) {
            $data['usage'] = $this->usage->toArray();
        }

        return $data;
    }
}
