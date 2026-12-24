<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type UsageCostsResultAmountType from UsageCostsResultAmount
 *
 * @phpstan-type UsageCostsResultType array{object: 'organization.costs.result', amount: UsageCostsResultAmountType, line_item?: string|null, model?: string|null, token_type?: string|null, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, quantity?: float|int|null, quantity_unit?: string|null, api_source?: string|null, completion_window?: string|null}
 *
 * @implements ResponseContract<UsageCostsResultType>
 */
final class UsageCostsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageCostsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.costs.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly UsageCostsResultAmount $amount,
        public readonly ?string $lineItem,
        public readonly ?string $model,
        public readonly ?string $tokenType,
        public readonly ?string $projectId,
        public readonly ?string $userId,
        public readonly ?string $apiKeyId,
        public readonly ?float $quantity,
        public readonly ?string $quantityUnit,
        public readonly ?string $apiSource,
        public readonly ?string $completionWindow,
    ) {}

    /**
     * @param  UsageCostsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            amount: UsageCostsResultAmount::from($attributes['amount']),
            lineItem: $attributes['line_item'] ?? null,
            model: $attributes['model'] ?? null,
            tokenType: $attributes['token_type'] ?? null,
            projectId: $attributes['project_id'] ?? null,
            userId: $attributes['user_id'] ?? null,
            apiKeyId: $attributes['api_key_id'] ?? null,
            quantity: $attributes['quantity'] ?? null,
            quantityUnit: $attributes['quantity_unit'] ?? null,
            apiSource: $attributes['api_source'] ?? null,
            completionWindow: $attributes['completion_window'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'amount' => $this->amount->toArray(),
            'line_item' => $this->lineItem,
            'model' => $this->model,
            'token_type' => $this->tokenType,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'quantity' => $this->quantity,
            'quantity_unit' => $this->quantityUnit,
            'api_source' => $this->apiSource,
            'completion_window' => $this->completionWindow,
        ];
    }
}
