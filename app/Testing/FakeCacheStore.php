<?php

namespace App\Testing;

use Illuminate\Contracts\Cache\Store;

class FakeCacheStore implements Store
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public array $data = [];

    public function get($key)
    {
        return $this->data[$key] ?? null;
    }

    public function put($key, $value, $seconds)
    {
        $this->data[$key] = $value;
    }

    public function increment($key, $value = 1)
    {
        return $this->data[$key] += $value;
    }

    public function decrement($key, $value = 1)
    {
        return $this->data[$key] -= $value;
    }

    public function forever($key, $value)
    {
        $this->data[$key] = $value;
    }

    public function forget($key)
    {
        unset($this->data[$key]);
    }

    public function flush()
    {
        $this->data = [];
    }

    public function getPrefix()
    {
        return '';
    }

    public function many(array $keys)
    {
        throw new \Exception('Not implemented');
    }

    public function putMany(array $values, $seconds)
    {
        throw new \Exception('Not implemented');
    }
}
