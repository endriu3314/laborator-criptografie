<?php

namespace AndreiCroitoruRusan\AdapterPattern\Stripe;

use AndreiCroitoruRusan\AdapterPattern\PaymentProcessor;

class StripeAdapter implements PaymentProcessor
{
    private readonly StripeGateway $gateway;

    public function __construct()
    {
        $this->gateway = new StripeGateway();
    }

    public function processPayment(float $amount, string $currency): bool
    {
        return $this->gateway->charge($amount * 100, $currency);
    }

    public function refund(float $amount): bool
    {
        return $this->gateway->issueRefound($amount * 100);
    }
}