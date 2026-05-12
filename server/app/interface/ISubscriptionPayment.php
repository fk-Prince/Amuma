<?php

namespace App\Interface;

interface ISubscriptionPayment
{
    public function subscriptionInvoice(array $payload, array $subscription);
    public function renewSubscriptionInvoice(array $payload, array $subscription);
}
