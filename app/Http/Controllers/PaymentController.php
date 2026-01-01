<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Billing\StripeGateway;

class PaymentController extends Controller
{
    public function store(Request $request) {
        $gateway = new StripeGateway();
    }
}
