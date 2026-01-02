<?php

namespace App\Demo;

class MagicDemo
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function __call(string $method, array $arguments) {
        return "instance call to {$method} with " . json_encode($arguments);
    }

    public static function __callStatic(string $method, array $arguments) {
        return "static call to {$method} with " . json_encode($arguments);
    }
}
