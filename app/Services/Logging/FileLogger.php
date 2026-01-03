<?php

namespace App\Services\Logging;

use App\Contracts\Logger;

class FileLogger implements Logger
{
    public function log(string $message): void
    {
        // Write to file
        file_put_contents(
            storage_path('logs/file.log'),
            "[FILE] {$message}\n",
            FILE_APPEND
        );
    }
}