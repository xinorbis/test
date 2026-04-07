<?php

namespace App\Http\Services\Gateways;

use App\Events\GatewayTwoPaymentStatusChanged;
use App\Http\Fetchers\GatewayTwoFetcher;
use App\Http\Requests\GatewayTwoRequest;
use App\Http\Services\Gateways\Config\GatewayTwo as GatewayConfig;
use App\Models\GatewayPayment;

class GatewayTwo implements PaymentGateway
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

        GatewayTwoPaymentStatusChanged::dispatch($payment);
    }

    public function sendPayment(GatewayPayment $payment): void
    {
        $request = (new GatewayTwoRequest($payment))->getRequestData();

        (new GatewayTwoFetcher())->sendPaymentData($request);
    }
}
