<?php

namespace App\Http\Validators;

use App\Http\Services\Gateways\Config\GatewayTwo;
use App\Models\GatewayPayment;
use Illuminate\Support\Facades\Validator;

class GatewayTwoPayment extends BaseValidator
{
    public static function validate(array $payment): array {
        $gatewayConfig = new GatewayTwo();
        $availableStatuses = implode(',', GatewayPayment::STATUSES[$gatewayConfig::GATEWAY_NAME]);

        $validation = Validator::make($payment, [
            'project' => 'required|integer',
            'invoice' => 'required|integer',
            'status' => 'required|string|in:' . $availableStatuses,
            'amount' => 'required|integer',
            'amount_paid' => 'required|integer',
            'rand' => 'required|string',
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
