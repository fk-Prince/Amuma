<?php

namespace App\Interface;

interface IPaymentMethod
{
    public function createInvoice(array $payload);
}
