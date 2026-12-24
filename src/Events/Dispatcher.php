<?php

declare(strict_types=1);

namespace OpenAI\Events;

use OpenAI\Contracts\DispatcherContract;
use Psr\EventDispatcher\EventDispatcherInterface;

/**
 * @internal
 */
final readonly class Dispatcher implements DispatcherContract
{
    /**
     * Creates a new dispatcher that forwards the events to the given PSR-14 event dispatcher.
     */
    public function __construct(
        private EventDispatcherInterface $events
    ) {
        // ..
    }

    /**
     * {@inheritDoc}
     */
    public function dispatch(object $event): void
    {
        $this->events->dispatch($event);
    }
}
