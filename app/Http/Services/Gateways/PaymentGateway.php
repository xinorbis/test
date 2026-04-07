<?php

namespace App\Http\Services\Gateways;

use App\Models\GatewayPayment;

interface PaymentGateway
{
    public function changeStatus() : void;

    public function sendPayment(GatewayPayment $payment): void;
}
