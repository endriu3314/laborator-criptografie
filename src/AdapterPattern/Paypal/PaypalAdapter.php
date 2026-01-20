<?php

namespace AndreiCroitoruRusan\AdapterPattern\Paypal;

use AndreiCroitoruRusan\AdapterPattern\PaymentProcessor;

class PaypalAdapter implements PaymentProcessor
{
    private readonly PaypalGateway $gateway;

    public function __construct()
    {
        $this->gateway = new PaypalGateway();
    }

    public function processPayment(float $amount, string $currency): bool
    {
        return $this->gateway->executePayment($amount, $currency);
    }

    public function refund(float $amount): bool
    {
        return $this->gateway->reverseTransaction($amount);
    }
}