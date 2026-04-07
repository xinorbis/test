<?php

namespace App\Http\Fetchers;

use App\Http\Services\Gateways\Config\GatewayTwo;
use Illuminate\Support\Facades\Http;

class GatewayTwoFetcher
{
    public function sendPaymentData(array $payment): void
    {
        $key = $payment['sign'];

        unset($payment['sign']);

        Http::withHeaders([
            'Authorization' => $key,
        ])->post((new GatewayTwo())->getUrl(), $payment);
    }
}