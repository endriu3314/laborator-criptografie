<?php

namespace AndreiCroitoruRusan\ObserverPattern;

use AndreiCroitoruRusan\ObserverPattern\EventBus\EventBus;
use AndreiCroitoruRusan\ObserverPattern\Events\UserLoggedInEvent;
use AndreiCroitoruRusan\ObserverPattern\Events\UserRegisteredEvent;
use AndreiCroitoruRusan\ObserverPattern\Events\UserUpdateEvent;
use SensitiveParameter;

class UserRepository
{
    public function __construct(public readonly EventBus $bus)
    {
    }

    public function register(string $userId, string $email, string $name, #[SensitiveParameter] string $password): void
    {
        // do register in DB
        $this->bus->dispatchEvent(new UserRegisteredEvent($userId, $email, $name));
    }

    public function login(string $email, #[SensitiveParameter] string $password): bool
    {
        // do login in DB
        $this->bus->dispatchEvent(new UserLoggedInEvent($email));
        return true;
    }

    public function updatePassword(string $email, string $newPassword): void
    {
        $oldData = [];
        $newData = [
            'password' => $newPassword,
        ];
        $this->bus->dispatchEvent(new UserUpdateEvent($email, $oldData, $newData));
    }

}