<?php

namespace App\Http\Fetchers;

use App\Http\Services\Gateways\Config\GatewayOne;
use Illuminate\Support\Facades\Http;

class GatewayOneFetcher
{
    public function sendPaymentData(array $payment): void
    {
        Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post((new GatewayOne())->getUrl(), $payment);
    }
}
