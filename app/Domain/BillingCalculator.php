<?php

namespace App\Domain;

class BillingCalculator
{
    public function yearlyPrice(Money $monthly) : Money {
        return new Money(
            $monthly->cents * 12, 
            $monthly->currency
        );
    }
}
