<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\LiveContract;
use OpenAI\Contracts\Resources\LiveSessionsContract;

final class Live extends Resource implements LiveContract
{
    public function sessions(): LiveSessionsContract
    {
        return new LiveSessions($this->transporter, $this->events);
    }
}
