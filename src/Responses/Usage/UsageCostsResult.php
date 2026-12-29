<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type UsageCostsResultAmountType from UsageCostsResultAmount
 *
 * @phpstan-type UsageCostsResultType array{object: 'organization.costs.result', amount: UsageCostsResultAmountType, list_amount?: UsageCostsResultAmountType|null, line_item?: string|null, model?: string|null, model_family?: string|null, token_type?: string|null, organization_id?: string|null, organization_name?: string|null, project_id?: string|null, project_name?: string|null, user_id?: string|null, user_email?: string|null, api_key_id?: string|null, quantity?: float|int|null, quantity_unit?: string|null, api_source?: string|null, completion_window?: string|null}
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
        public readonly ?UsageCostsResultAmount $listAmount,
        public readonly ?string $lineItem,
        public readonly ?string $model,
        public readonly ?string $modelFamily,
        public readonly ?string $tokenType,
        public readonly ?string $organizationId,
        public readonly ?string $organizationName,
        public readonly ?string $projectId,
        public readonly ?string $projectName,
        public readonly ?string $userId,
        public readonly ?string $userEmail,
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
            listAmount: isset($attributes['list_amount']) ? UsageCostsResultAmount::from($attributes['list_amount']) : null,
            lineItem: $attributes['line_item'] ?? null,
            model: $attributes['model'] ?? null,
            modelFamily: $attributes['model_family'] ?? null,
            tokenType: $attributes['token_type'] ?? null,
            organizationId: $attributes['organization_id'] ?? null,
            organizationName: $attributes['organization_name'] ?? null,
            projectId: $attributes['project_id'] ?? null,
            projectName: $attributes['project_name'] ?? null,
            userId: $attributes['user_id'] ?? null,
            userEmail: $attributes['user_email'] ?? null,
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
            'list_amount' => $this->listAmount?->toArray(),
            'line_item' => $this->lineItem,
            'model' => $this->model,
            'model_family' => $this->modelFamily,
            'token_type' => $this->tokenType,
            'organization_id' => $this->organizationId,
            'organization_name' => $this->organizationName,
            'project_id' => $this->projectId,
            'project_name' => $this->projectName,
            'user_id' => $this->userId,
            'user_email' => $this->userEmail,
            'api_key_id' => $this->apiKeyId,
            'quantity' => $this->quantity,
            'quantity_unit' => $this->quantityUnit,
            'api_source' => $this->apiSource,
            'completion_window' => $this->completionWindow,
        ];
    }
}
