<?php

namespace AndreiCroitoruRusan\AdapterPattern;

class OrderService
{
    private ?PaymentProcessor $paymentProcessor = null;

    public function setPaymentProcessor(PaymentProcessor $paymentProcessor)
    {
        $this->paymentProcessor = $paymentProcessor;
    }

    public function placeOrder(float $total): bool
    {
        return $this->paymentProcessor?->processPayment($total, 'RON') ?? false;
    }

    public function refundOrder(float $amount): bool
    {
        return $this->paymentProcessor?->refund($amount) ?? false;
    }
}