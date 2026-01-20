<?php

namespace AndreiCroitoruRusan\ObserverPattern\EventBus;

use AndreiCroitoruRusan\ObserverPattern\Events\Event;
use AndreiCroitoruRusan\ObserverPattern\Handler\EventHandler;
use AndreiCroitoruRusan\ObserverPattern\Handler\Handles;
use ReflectionClass;

class AttributeEventBus implements EventBus
{
    private array $handlers = [];

    public function register(EventHandler $handler): void
    {
        $reflection = new ReflectionClass($handler);

        foreach ($reflection->getAttributes(Handles::class) as $attribute) {
            $handles = $attribute->newInstance();
            $this->handlers[$handles->event][] = $handler;
        }
    }

    public function dispatchEvent(Event $event): void
    {
        echo "\nDispatching event: {$event->eventType()}\n";

        if (! isset($this->handlers[$event->eventType()])) {
            return;
        }

        $handlers = $this->handlers[$event->eventType()];
        foreach ($handlers as $handler) {
            $handler->handle($event);
        }
    }
}