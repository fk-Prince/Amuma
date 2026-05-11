<?php

namespace App\Enum;

use Carbon\Carbon;
use DateTime;

enum BillingIntervalEnum: string
{
    case MONTHLY = 'monthly';
    case SEMI_ANNUALLY = 'semi-annually';
    case YEARLY = 'yearly';

    public function addTo(DateTime $date)
    {
        $carbonDate = Carbon::parse($date);

        return match ($this) {
            self::MONTHLY => $carbonDate->copy()->addMonth(),
            self::SEMI_ANNUALLY => $carbonDate->copy()->addMonths(6),
            self::YEARLY => $carbonDate->copy()->addYear(),
        };
    }

    public function totalAmount(float $amount)
    {
        return match ($this) {
            self::MONTHLY => $amount,
            self::SEMI_ANNUALLY => $amount * 6,
            self::YEARLY => $amount * 12,
        };
    }
}
