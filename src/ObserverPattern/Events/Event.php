<?php

namespace AndreiCroitoruRusan\ObserverPattern\Events;

use DateTimeImmutable;

interface Event
{
    public function eventType(): string;
    public function occuredAt(): DateTimeImmutable;
}