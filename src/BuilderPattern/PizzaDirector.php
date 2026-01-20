<?php

namespace AndreiCroitoruRusan\BuilderPattern;

class PizzaDirector
{
    public function makeMargherita(PizzaBuilder $builder): Pizza
    {
        return $builder
            ->addTopping('tomato sauce')
            ->addTopping('mozzarella')
            ->addTopping('basil')
            ->build();
    }

    public function makePepperoni(PizzaBuilder $builder): Pizza
    {
        return $builder
            ->addTopping('tomato sauce')
            ->addTopping('mozzarella')
            ->addTopping('pepperoni')
            ->build();
    }
}