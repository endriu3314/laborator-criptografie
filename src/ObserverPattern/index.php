<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use AndreiCroitoruRusan\ObserverPattern\EventBus\AttributeEventBus;
use AndreiCroitoruRusan\ObserverPattern\Handler\UserActivityLoggerHandler;
use AndreiCroitoruRusan\ObserverPattern\Handler\WelcomeEmailHandler;
use AndreiCroitoruRusan\ObserverPattern\UserRepository;

$bus = new AttributeEventBus();

$bus->register(new UserActivityLoggerHandler());
$bus->register(new WelcomeEmailHandler());

$userRepository = new UserRepository($bus);
$userRepository->register(1, "test@test.com", "Andrei", "password");
$userRepository->login("test@test.com", "password");
$userRepository->updatePassword("test@test.com", "new_password");
