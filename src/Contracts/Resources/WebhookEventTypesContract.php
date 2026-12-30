<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Webhooks\EventTypes\WebhookEventTypeListResponse;

interface WebhookEventTypesContract
{
    /**
     * List the event types that the current project can use.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/subresources/event_types/methods/list
     */
    public function list(): WebhookEventTypeListResponse;
}
