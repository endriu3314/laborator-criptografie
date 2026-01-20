<?php

use AndreiCroitoruRusan\AdapterPattern\OrderService;
use AndreiCroitoruRusan\AdapterPattern\Paypal\PaypalAdapter;
use AndreiCroitoruRusan\AdapterPattern\Stripe\StripeAdapter;

require_once __DIR__ . '/../../vendor/autoload.php';

$stripe = new StripeAdapter();
$paypal = new PaypalAdapter();
$orderService = new OrderService();

$orderService->setPaymentProcessor($stripe);
$orderService->placeOrder(39.99);
$orderService->refundOrder(39.99);

$orderService->setPaymentProcessor($paypal);
$orderService->placeOrder(39.99);

$orderService->setPaymentProcessor($stripe);
$orderService->refundOrder(39.99);