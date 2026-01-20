<?php

namespace AndreiCroitoruRusan\BuilderPattern;

class Pizza
{
    public function __construct(
        public PizzaSize $size,
        public array     $toppings,
        public bool      $extraCheese,
        public CrustType $crustType,
        public bool      $includeDelivery = false
    )
    {
    }

    public function __toString(): string
    {
        return sprintf(
            "Pizza: %s size, %s toppings, %s cheese, %s crust & %s delivery",
            $this->size->name,
            implode(', ', $this->toppings),
            $this->extraCheese ? 'extra ' : '',
            $this->crustType->name,
            $this->includeDelivery ? 'delivery' : 'no delivery'
        );
    }

    public function getPrice(): float
    {
        return 0. +
            match ($this->size) {
                PizzaSize::Small => 10,
                PizzaSize::Medium => 15,
                PizzaSize::Large => 20,
            } +
            count($this->toppings) * 2 +
            ($this->extraCheese ? 2 : 0) +
            match ($this->crustType) {
                CrustType::Thin => 0,
                CrustType::Thick => 1,
            } +
            ($this->includeDelivery ? 5 : 0);
    }
}