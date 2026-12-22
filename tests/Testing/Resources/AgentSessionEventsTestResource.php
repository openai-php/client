<?php

use OpenAI\Resources\AgentSessionEvents;
use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Testing\ClientFake;

it('records an agent session events create request', function (): void {
    $fake = new ClientFake([
        '',
    ]);

    $fake->agents()->sessions()->events()->create('sess_abc123', [
        'events' => [['type' => 'agent.session.input.cancel']],
    ]);

    $fake->assertSent(AgentSessionEvents::class, function ($method, $sessionId, $parameters): bool {
        return $method === 'create' &&
            $sessionId === 'sess_abc123' &&
            $parameters['events'][0]['type'] === 'agent.session.input.cancel';
    });
});

it('records an agent session events stream request', function (): void {
    $fake = new ClientFake([
        AgentSessionStreamedResponse::fake(),
    ]);

    $fake->agents()->sessions()->events()->stream('sess_abc123');

    $fake->assertSent(AgentSessionEvents::class, function ($method, $sessionId): bool {
        return $method === 'stream' &&
            $sessionId === 'sess_abc123';
    });
});
