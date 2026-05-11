<?php

namespace  App\Factory;

use App\Service\SubscriptionService;
use App\Service\Payment\CardPayment;
use App\Service\Payment\GCashPayment;

class PaymentFactory
{
    public static function make(string $method, SubscriptionService $subscriptionService)
    {
        return match ($method) {
            'GCASH' => new GCashPayment($subscriptionService),
            'CREDIT-CARD' => new CardPayment($subscriptionService),
            default => throw new \Exception("Unsupported payment method"),
        };
    }
}
