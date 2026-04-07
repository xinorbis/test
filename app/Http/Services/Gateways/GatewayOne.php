<?php

namespace App\Http\Services\Gateways;

use App\Events\GatewayOnePaymentStatusChanged;
use App\Http\Fetchers\GatewayOneFetcher;
use App\Http\Requests\GatewayOneRequest;
use App\Http\Services\Gateways\Config\GatewayOne as GatewayConfig;
use App\Models\GatewayPayment;

class GatewayOne implements PaymentGateway
{
    public function changeStatus(): void {
        $gatewayConfig = new GatewayConfig();
        $payment = GatewayPayment::getRandomPayment($gatewayConfig::GATEWAY_NAME);
        $todaySum = GatewayPayment::getTotalTodaySum($gatewayConfig::GATEWAY_NAME);

        if ($todaySum + $payment->amount_paid > $gatewayConfig->getLimit()) {
            return;
        }

        if (!$payment->changeStatus()) {
            return;
        }

        GatewayOnePaymentStatusChanged::dispatch($payment);
    }

    public function sendPayment(GatewayPayment $payment): void
    {
        $request = (new GatewayOneRequest($payment))->getRequestData();

        (new GatewayOneFetcher())->sendPaymentData($request);
    }
}
