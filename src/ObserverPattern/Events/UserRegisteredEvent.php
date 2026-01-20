<?php

namespace AndreiCroitoruRusan\ObserverPattern\Events;

use DateTimeImmutable;

final readonly class UserRegisteredEvent implements Event
{
    public const string EVENT_NAME = 'user.registered';

    public function __construct(
        public string $userId,
        public string $email,
        public string $name,
    )
    {
    }

    public function eventType(): string
    {
        return self::EVENT_NAME;
    }

    public function occuredAt(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}