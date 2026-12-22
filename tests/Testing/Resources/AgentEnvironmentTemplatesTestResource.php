<?php

use OpenAI\Resources\AgentEnvironmentTemplates;
use OpenAI\Responses\Agents\Environments\Templates\AgentEnvironmentTemplateDeleteResponse;
use OpenAI\Responses\Agents\Environments\Templates\AgentEnvironmentTemplateListResponse;
use OpenAI\Responses\Agents\Environments\Templates\AgentEnvironmentTemplateResponse;
use OpenAI\Testing\ClientFake;

it('records an agent environment templates create request', function (): void {
    $fake = new ClientFake([
        AgentEnvironmentTemplateResponse::fake(),
    ]);

    $fake->agents()->environments()->templates()->create([
        'name' => 'Python data tools',
    ]);

    $fake->assertSent(AgentEnvironmentTemplates::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['name'] === 'Python data tools';
    });
});

it('records an agent environment templates list request', function (): void {
    $fake = new ClientFake([
        AgentEnvironmentTemplateListResponse::fake(),
    ]);

    $fake->agents()->environments()->templates()->list([
        'limit' => 10,
    ]);

    $fake->assertSent(AgentEnvironmentTemplates::class, function ($method, $parameters): bool {
        return $method === 'list' &&
            $parameters['limit'] === 10;
    });
});

it('records an agent environment templates retrieve request', function (): void {
    $fake = new ClientFake([
        AgentEnvironmentTemplateResponse::fake(),
    ]);

    $fake->agents()->environments()->templates()->retrieve('envtmpl_abc123');

    $fake->assertSent(AgentEnvironmentTemplates::class, function ($method, $id): bool {
        return $method === 'retrieve' &&
            $id === 'envtmpl_abc123';
    });
});

it('records an agent environment templates update request', function (): void {
    $fake = new ClientFake([
        AgentEnvironmentTemplateResponse::fake(),
    ]);

    $fake->agents()->environments()->templates()->update('envtmpl_abc123', [
        'name' => 'Python data tools (updated)',
    ]);

    $fake->assertSent(AgentEnvironmentTemplates::class, function ($method, $id, $parameters): bool {
        return $method === 'update' &&
            $id === 'envtmpl_abc123' &&
            $parameters['name'] === 'Python data tools (updated)';
    });
});

it('records an agent environment templates delete request', function (): void {
    $fake = new ClientFake([
        AgentEnvironmentTemplateDeleteResponse::fake(),
    ]);

    $fake->agents()->environments()->templates()->delete('envtmpl_abc123');

    $fake->assertSent(AgentEnvironmentTemplates::class, function ($method, $id): bool {
        return $method === 'delete' &&
            $id === 'envtmpl_abc123';
    });
});
