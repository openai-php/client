<?php

declare(strict_types=1);

namespace OpenAI\Events;

use Closure;
use Psr\EventDispatcher\EventDispatcherInterface;

/**
 * @internal
 */
final readonly class CallableEventDispatcher implements EventDispatcherInterface
{
    /**
     * Creates a PSR-14 event dispatcher that hands the events to the given callback, used for dispatchers that are not PSR-14.
     *
     * @param  Closure(object): mixed  $callback
     */
    public function __construct(
        private Closure $callback
    ) {
        // ..
    }

    public function dispatch(object $event): object
    {
        ($this->callback)($event);

        return $event;
    }
}
