<?php

namespace OpenAI\Testing\Responses\Fixtures\Webhooks;

final class WebhookEndpointWithSecretResponseFixture
{
    public const ATTRIBUTES = [
        ...WebhookEndpointResponseFixture::ATTRIBUTES,
        'signing_secret' => 'whsec_dGVzdC1zaWduaW5nLXNlY3JldA==',
    ];
}
