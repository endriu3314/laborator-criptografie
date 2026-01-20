<?php

namespace AndreiCroitoruRusan\ObserverPattern\Handler;

use AndreiCroitoruRusan\ObserverPattern\Events\Event;
use AndreiCroitoruRusan\ObserverPattern\Events\UserLoggedInEvent;
use AndreiCroitoruRusan\ObserverPattern\Events\UserRegisteredEvent;
use AndreiCroitoruRusan\ObserverPattern\Events\UserUpdateEvent;

#[Handles(UserLoggedInEvent::EVENT_NAME)]
#[Handles(UserRegisteredEvent::EVENT_NAME)]
#[Handles(UserUpdateEvent::EVENT_NAME)]
class UserActivityLoggerHandler implements EventHandler
{
    public function handle(Event $event): void
    {
        match ($event->eventType()) {
             UserLoggedInEvent::EVENT_NAME => $this->handleUserLogged($event),
            UserRegisteredEvent::EVENT_NAME => $this->handleUserRegistered($event),
            UserUpdateEvent::EVENT_NAME => $this->handleUserUpdated($event),
            default => throw new \Exception('Invalid event type')
        };
    }

    private function handleUserLogged(UserLoggedInEvent $event): void
    {
        echo "Logging user activity: {$event->userEmail} logged in";
    }

    private function handleUserRegistered(UserRegisteredEvent $event): void
    {
        echo "Logging user activity: {$event->userId} registered";
    }

    private function handleUserUpdated(UserUpdateEvent $event): void
    {
        echo "Logging user activity: {$event->userId} updated";
    }
}