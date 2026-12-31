<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\WebhookEventTypesContract;
use OpenAI\Resources\WebhookEventTypes;
use OpenAI\Responses\Webhooks\EventTypes\WebhookEventTypeListResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class WebhookEventTypesTestResource implements WebhookEventTypesContract
{
    use Testable;

    public function resource(): string
    {
        return WebhookEventTypes::class;
    }

    public function list(): WebhookEventTypeListResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }
}
