<?php

namespace App\Domain;

class Money
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly int $cents,
        public readonly string $currency = 'USD'
    )
    {}

    public function formatted() : string {
        return sprintf(
            '%s %.2f',
            $this->currency,
            $this->cents / 100
        );
    }
}
