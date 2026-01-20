<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use AndreiCroitoruRusan\BuilderPattern\CrustType;
use AndreiCroitoruRusan\BuilderPattern\PizzaBuilder;
use AndreiCroitoruRusan\BuilderPattern\PizzaDirector;
use AndreiCroitoruRusan\BuilderPattern\PizzaSize;

$pizzaDirector = new PizzaDirector();

$margherita = $pizzaDirector->makeMargherita(
    new PizzaBuilder()
        ->setSize(PizzaSize::Large)
        ->includeDelivery()
);

$pepperoni = $pizzaDirector->makePepperoni(
    new PizzaBuilder()
        ->includeDelivery(false)
);

$customPizza = new PizzaBuilder()
    ->setSize(PizzaSize::Small)
    ->addTopping('tomato sauce')
    ->addTopping('mozarella')
    ->addTopping('mushrooms')
    ->includeExtraCheese()
    ->setCrustType(CrustType::Thick)
    ->includeDelivery()
    ->build();

echo $margherita . "\n\n";
echo $pepperoni . "\n\n";
echo $customPizza;