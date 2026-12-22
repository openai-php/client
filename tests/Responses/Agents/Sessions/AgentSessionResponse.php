<?php

use OpenAI\Responses\Agents\Sessions\AgentSessionResponse;
use OpenAI\Responses\Agents\Sessions\Objects\SessionAgent;
use OpenAI\Responses\Responses\CreateResponseUsage;

test('from', function (): void {
    $result = AgentSessionResponse::from(agentSessionResource(), meta());

    expect($result)
        ->id->toBe('sess_abc123')
        ->object->toBe('agent.session')
        ->createdAt->toBe(1792606459)
        ->lastActiveAt->toBe(1792606461)
        ->status->toBe('idle')
        ->error->toBeNull()
        ->metadata->toBe(['purpose' => 'support'])
        ->vaultIds->toBe([])
        ->agent->toBeInstanceOf(SessionAgent::class)
        ->environment->toBe(['type' => 'none'])
        ->requiredActions->toBe([])
        ->usage->toBeInstanceOf(CreateResponseUsage::class);

    expect($result->usage)
        ->inputTokens->toBe(7372)
        ->outputTokens->toBe(5)
        ->totalTokens->toBe(7377);
});

test('from with a required action and no usage', function (): void {
    $result = AgentSessionResponse::from(agentSessionListResource()['data'][1], meta());

    expect($result)
        ->status->toBe('requires_action')
        ->vaultIds->toBe(['vault_abc123'])
        ->usage->toBeNull();

    expect($result->requiredActions[0])
        ->toBe(['type' => 'function_call', 'call_id' => 'call_abc123', 'name' => 'get_invoice', 'arguments' => '{"number":"INV-1"}', 'turn_id' => 'turn_abc123']);
});

test('as array accessible', function (): void {
    $result = AgentSessionResponse::from(agentSessionResource(), meta());

    expect($result['status'])
        ->toBe('idle');
});

test('to array', function (): void {
    $result = AgentSessionResponse::from(agentSessionResource(), meta());

    expect($result->toArray())
        ->toBe(agentSessionResource());
});

test('to array with no usage', function (): void {
    $attributes = agentSessionListResource()['data'][1];

    expect(AgentSessionResponse::from($attributes, meta())->toArray())
        ->toBe($attributes);
});

test('fake', function (): void {
    $response = AgentSessionResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentSessionResponse::class)
        ->object->toBe('agent.session');
});

test('from reads the spend control, review and agent settings', function (): void {
    $result = AgentSessionResponse::from(agentSessionResource(), meta());

    expect($result)
        ->spendControl->toBe(['consumed' => 0, 'limit' => null])
        ->review->toBe('none')
        ->accessPrograms->toBeNull()
        ->expiresAfter->toBeNull()
        ->promptCacheOptions->toBeNull()
        ->and($result->agent)
        ->compaction->toBe(['async' => false])
        ->experimental->toBe(['time_awareness' => false]);
});

test('from and to array with every optional session field', function (): void {
    $attributes = [
        ...agentSessionResource(),
        'status' => 'requires_action',
        'required_actions' => [[
            'type' => 'mcp_approval_request',
            'request_id' => 'mcpr_abc123',
            'turn_id' => 'turn_abc123',
            'request' => ['name' => 'refund_order', 'arguments' => '{"order":123}', 'server_label' => 'billing'],
        ]],
        'access_programs' => ['cyber' => 'standard'],
        'expires_after' => ['anchor' => 'last_active_at', 'minutes' => 60],
        'prompt_cache_options' => ['ttl' => '12h'],
    ];

    $result = AgentSessionResponse::from($attributes, meta());

    expect($result)
        ->requiredActions->toBe($attributes['required_actions'])
        ->accessPrograms->toBe(['cyber' => 'standard'])
        ->expiresAfter->toBe(['anchor' => 'last_active_at', 'minutes' => 60])
        ->promptCacheOptions->toBe(['ttl' => '12h'])
        ->and($result->toArray())->toBe($attributes);
});

test('from and to array without the spend control, review and agent settings', function (): void {
    $attributes = agentSessionResource();
    unset($attributes['spend_control'], $attributes['review'], $attributes['agent']['compaction'], $attributes['agent']['experimental']);

    $result = AgentSessionResponse::from($attributes, meta());

    expect($result)
        ->spendControl->toBeNull()
        ->review->toBeNull()
        ->and($result->agent)
        ->compaction->toBeNull()
        ->experimental->toBeNull()
        ->and($result->toArray())->toBe($attributes);
});

test('keeps the expiry and prompt cache options as sent', function (string $key, mixed $value, bool $sent): void {
    $attributes = agentSessionResource();

    if ($sent) {
        $attributes[$key] = $value;
    } else {
        unset($attributes[$key]);
    }

    $result = AgentSessionResponse::from($attributes, meta());

    expect($result->toArray())->toBe($attributes)
        ->and($key === 'expires_after' ? $result->expiresAfter : $result->promptCacheOptions)->toBe($value);
})->with([
    'expires_after omitted' => ['expires_after', null, false],
    'expires_after null' => ['expires_after', null, true],
    'expires_after set' => ['expires_after', ['anchor' => 'last_active_at', 'minutes' => 60], true],
    'prompt_cache_options omitted' => ['prompt_cache_options', null, false],
    'prompt_cache_options null' => ['prompt_cache_options', null, true],
    'prompt_cache_options set' => ['prompt_cache_options', ['ttl' => '12h'], true],
]);
