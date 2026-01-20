<?php

namespace AndreiCroitoruRusan\AdapterPattern\Stripe;

class StripeGateway
{
    public function charge(float $amountInCents, string $currency): bool
    {
        echo "[Stripe]: Charging " . $amountInCents / 100 . " $currency\n";
        return true;
    }

    public function issueRefound(float $amountInCents): bool
    {
        echo "[Stripe]: Refunding " . $amountInCents / 100 . "\n";
        return true;
    }
}