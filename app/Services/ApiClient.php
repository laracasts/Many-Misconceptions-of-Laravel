<?php

namespace App\Services;

class ApiClient
{
    private string $instanceId;
    
    public function __construct()
    {
        // Simulating expensive initialization
        $this->instanceId = uniqid('api_');
    }
    
    public function getInstanceId(): string
    {
        return $this->instanceId;
    }
}