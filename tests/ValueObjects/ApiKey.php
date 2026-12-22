<?php

// Generate test for API key value object...

use OpenAI\ValueObjects\ApiKey;

it('can be created from a string', function (): void {
    $apiKey = ApiKey::from('foo');

    expect($apiKey->toString())->toBe('foo');
});
