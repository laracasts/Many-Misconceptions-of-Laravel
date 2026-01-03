<?php

namespace App\Services\Billing;

use App\Contracts\Logger;

final class StripeGateway
{

    public function __construct(public Logger $logger) {}

    public function charge(int $cents): bool
    {
        $this->logger->log('charge was made');
        return true;
    }
}