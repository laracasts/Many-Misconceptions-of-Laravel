<?php

namespace App\Services\Billing;

final class StripeGateway
{
    public function charge(int $cents): bool
    {
        return true;
    }
}