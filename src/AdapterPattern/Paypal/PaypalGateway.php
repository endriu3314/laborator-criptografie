<?php

namespace AndreiCroitoruRusan\AdapterPattern\Paypal;

class PaypalGateway
{
    public function executePayment(float $amount, string $currency): bool {
        echo "[Paypal]: Executing " . $amount . " $currency\n";
        return true;
    }

    public function reverseTransaction(float $amount): bool {
        echo "[Paypal]: Reverse " . $amount . "\n";
        return true;
    }
}