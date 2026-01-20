<?php

namespace AndreiCroitoruRusan\AdapterPattern;

interface PaymentProcessor
{
    public function processPayment(float $amount, string $currency): bool;
    public function refund(float $amount): bool;
}