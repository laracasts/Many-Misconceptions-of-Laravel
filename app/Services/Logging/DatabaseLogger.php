<?php

namespace App\Services\Logging;

use App\Contracts\Logger;

class DatabaseLogger implements Logger
{
    public function log(string $message): void
    {
        // write to DB
    }
}