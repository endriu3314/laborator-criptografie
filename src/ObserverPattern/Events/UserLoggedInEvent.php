<?php

namespace AndreiCroitoruRusan\ObserverPattern\Events;

use DateTimeImmutable;

final readonly class UserLoggedInEvent implements Event
{
    public const string EVENT_NAME = 'user.logged_in';

    public function __construct(public string $userEmail)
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