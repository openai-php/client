<?php

declare(strict_types=1);

namespace OpenAI\Events;

use Psr\EventDispatcher\EventDispatcherInterface;

/**
 * @internal
 */
final readonly class NullEventDispatcher implements EventDispatcherInterface
{
    /**
     * Discards the given event, used when no event dispatcher has been configured.
     */
    public function dispatch(object $event): object
    {
        return $event;
    }
}
