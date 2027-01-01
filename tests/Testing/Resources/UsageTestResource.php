<?php

use OpenAI\Resources\Usage;
use OpenAI\Responses\Usage\UsageResponse;
use OpenAI\Testing\ClientFake;

it('records a usage request', function (string $name) {
    $fake = new ClientFake([UsageResponse::fake()]);
    $parameters = ['start_time' => 1796256000];

    $fake->usage()->{$name}($parameters);

    $fake->assertSent(Usage::class, fn ($method, $arguments): bool => $method === $name && $arguments === $parameters);
})->with(fn (): array => array_keys(usageResults()));
