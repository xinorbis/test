<?php

namespace App\Http\Validators;

use App\Http\Services\Gateways\Config\GatewayOne;
use App\Models\GatewayPayment;
use Illuminate\Support\Facades\Validator;

class GatewayOnePayment extends BaseValidator
{
    public static function validate(array $payment): array {
        $gatewayConfig = new GatewayOne();
        $availableStatuses = implode(',', GatewayPayment::STATUSES[$gatewayConfig::GATEWAY_NAME]);

        $validation = Validator::make($payment, [
            'merchant_id' => 'required|integer',
            'payment_id' => 'required|integer',
            'status' => 'required|string|in:' . $availableStatuses,
            'amount' => 'required|integer',
            'amount_paid' => 'required|integer',
            'timestamp' => 'required|integer',
        ]);

        if ($validation->fails()) {
            return [
                'status' => false,
                'errors' => $validation->errors(),
            ];
        }

        return [
            'status' => true,
        ];
    }
}
