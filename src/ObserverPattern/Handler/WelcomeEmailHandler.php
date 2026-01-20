<?php

namespace AndreiCroitoruRusan\ObserverPattern\Handler;

use AndreiCroitoruRusan\ObserverPattern\Events\Event;
use AndreiCroitoruRusan\ObserverPattern\Events\UserRegisteredEvent;

#[Handles(UserRegisteredEvent::EVENT_NAME)]
class WelcomeEmailHandler implements EventHandler
{
    public function handle(Event $event): void
    {
        if (! $event instanceof UserRegisteredEvent) {
            return;
        }

        echo "\nSending welcome email to user: {$event->email}";
    }
}