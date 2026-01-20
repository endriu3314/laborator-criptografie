<?php

namespace AndreiCroitoruRusan\ObserverPattern\Events;

use DateTimeImmutable;

final readonly class UserUpdateEvent implements Event
{
    public const string EVENT_NAME = 'user.updated';

    public function __construct(
        public string $userId,
        public array $oldUser,
        public array $newUser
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