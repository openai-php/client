<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type RetrieveJobResponseIntegrationType from RetrieveJobResponseIntegration
 * @phpstan-import-type RetrieveJobResponseMethodType from RetrieveJobResponseMethod
 *
 * @phpstan-type RetrieveJobResponseType array{id: string, object: string, model: string, created_at: int, finished_at: ?int, fine_tuned_model: ?string, hyperparameters?: array{n_epochs: int|string, batch_size: int|string|null, learning_rate_multiplier: float|string|null}, organization_id: string, result_files: array<int, string>, status: string, validation_file: ?string, training_file: string, trained_tokens: ?int, error: ?array{code: string, param: ?string, message: string}, seed?: ?int, estimated_finish?: ?int, integrations?: list<RetrieveJobResponseIntegrationType>|null, metadata?: array<array-key, string>|null, method?: RetrieveJobResponseMethodType|null}
 * @phpstan-type RetrieveJobResponseAttributes array{id: string, object: string, model: string, created_at: int, finished_at: ?int, fine_tuned_model: ?string, hyperparameters?: array{n_epochs: int|string, batch_size: int|string|null, learning_rate_multiplier: float|string|null}, organization_id: string, result_files: array<int, string>, status: string, validation_file: ?string, training_file: string, trained_tokens: ?int, error: ?array{code?: string, param?: ?string, message?: string}, seed?: ?int, estimated_finish?: ?int, integrations?: list<RetrieveJobResponseIntegrationType>|null, metadata?: array<array-key, string>|null, method?: RetrieveJobResponseMethodType|null}
 *
 * @implements ResponseContract<RetrieveJobResponseType>
 */
final class RetrieveJobResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<RetrieveJobResponseType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<int, string>  $resultFiles
     * @param  list<RetrieveJobResponseIntegration>|null  $integrations
     * @param  array<array-key, string>|null  $metadata
     */
    private function __construct(
        public readonly string $id,
        public readonly string $object,
        public readonly string $model,
        public readonly int $createdAt,
        public readonly ?int $finishedAt,
        public readonly ?string $fineTunedModel,
        public readonly ?RetrieveJobResponseHyperparameters $hyperparameters,
        public readonly string $organizationId,
        public readonly array $resultFiles,
        public readonly string $status,
        public readonly ?string $validationFile,
        public readonly string $trainingFile,
        public readonly ?int $trainedTokens,
        public readonly ?RetrieveJobResponseError $error,
        public readonly ?int $seed,
        public readonly ?int $estimatedFinish,
        public readonly ?array $integrations,
        public readonly ?array $metadata,
        public readonly ?RetrieveJobResponseMethod $method,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  RetrieveJobResponseAttributes  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            $attributes['id'],
            $attributes['object'],
            $attributes['model'],
            $attributes['created_at'],
            $attributes['finished_at'],
            $attributes['fine_tuned_model'],
            isset($attributes['hyperparameters'])
                ? RetrieveJobResponseHyperparameters::from($attributes['hyperparameters'])
                : null,
            $attributes['organization_id'],
            $attributes['result_files'],
            $attributes['status'],
            $attributes['validation_file'],
            $attributes['training_file'],
            $attributes['trained_tokens'],
            isset($attributes['error']['code'], $attributes['error']['message'])
                ? RetrieveJobResponseError::from($attributes['error'])
                : null,
            $attributes['seed'] ?? null,
            $attributes['estimated_finish'] ?? null,
            isset($attributes['integrations'])
                ? array_map(RetrieveJobResponseIntegration::from(...), $attributes['integrations'])
                : null,
            $attributes['metadata'] ?? null,
            isset($attributes['method']) ? RetrieveJobResponseMethod::from($attributes['method']) : null,
            $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $result = [
            'id' => $this->id,
            'object' => $this->object,
            'model' => $this->model,
            'created_at' => $this->createdAt,
            'finished_at' => $this->finishedAt,
            'fine_tuned_model' => $this->fineTunedModel,
            'organization_id' => $this->organizationId,
            'result_files' => $this->resultFiles,
            'status' => $this->status,
            'validation_file' => $this->validationFile,
            'training_file' => $this->trainingFile,
            'trained_tokens' => $this->trainedTokens,
            'error' => $this->error?->toArray(),
        ];

        if ($this->hyperparameters instanceof RetrieveJobResponseHyperparameters) {
            $result['hyperparameters'] = $this->hyperparameters->toArray();
        }

        return $result + array_filter([
            'seed' => $this->seed,
            'estimated_finish' => $this->estimatedFinish,
            'integrations' => $this->integrations === null
                ? null
                : array_map(static fn (RetrieveJobResponseIntegration $integration): array => $integration->toArray(), $this->integrations),
            'metadata' => $this->metadata,
            'method' => $this->method?->toArray(),
        ], static fn (mixed $value): bool => $value !== null);
    }
}
