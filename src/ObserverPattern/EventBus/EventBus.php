<?php

namespace AndreiCroitoruRusan\ObserverPattern\EventBus;

use AndreiCroitoruRusan\ObserverPattern\Events\Event;

interface EventBus
{
    public function dispatchEvent(Event $event): void;
}