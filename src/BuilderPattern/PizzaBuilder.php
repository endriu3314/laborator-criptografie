<?php

namespace AndreiCroitoruRusan\BuilderPattern;

class PizzaBuilder
{
    private PizzaSize $size = PizzaSize::Medium;
    private array $toppings = [];
    private bool $extraCheese = false;
    private CrustType $crustType = CrustType::Thin;
    private bool $includeDelivery = false;

    public function setSize(PizzaSize $size): self
    {
        $this->size = $size;
        return $this;
    }

    public function addTopping(string $topping): self
    {
        $this->toppings[] = $topping;
        return $this;
    }

    public function includeExtraCheese(bool $include = true): self
    {
        $this->extraCheese = $include;
        return $this;
    }

    public function setCrustType(CrustType $crustType): self
    {
        $this->crustType = $crustType;
        return $this;
    }

    public function includeDelivery(bool $include = true): self
    {
        $this->includeDelivery = $include;
        return $this;
    }

    public function build(): Pizza
    {
        return new Pizza(
            size: $this->size,
            toppings: $this->toppings,
            extraCheese: $this->extraCheese,
            crustType: $this->crustType,
            includeDelivery: $this->includeDelivery
        );
    }
}