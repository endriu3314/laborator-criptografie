<?php

namespace AndreiCroitoruRusan\ObserverPattern\Handler;

use AndreiCroitoruRusan\ObserverPattern\Events\Event;

interface EventHandler
{
    public function handle(Event $event): void;
}