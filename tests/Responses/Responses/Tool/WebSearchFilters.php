<?php

use OpenAI\Responses\Responses\Tool\WebSearchFilters;

test('from allowed domains', function () {
    $response = WebSearchFilters::from(['allowed_domains' => ['openai.com', 'php.net'], 'blocked_domains' => null]);

    expect($response)
        ->toBeInstanceOf(WebSearchFilters::class)
        ->allowedDomains->toBe(['openai.com', 'php.net'])
        ->blockedDomains->toBeNull()
        ->toArray()->toBe(['allowed_domains' => ['openai.com', 'php.net']]);
});

test('from blocked domains', function () {
    $response = WebSearchFilters::from(['blocked_domains' => ['reddit.com']]);

    expect($response)
        ->allowedDomains->toBeNull()
        ->blockedDomains->toBe(['reddit.com'])
        ->toArray()->toBe(['blocked_domains' => ['reddit.com']]);
});
