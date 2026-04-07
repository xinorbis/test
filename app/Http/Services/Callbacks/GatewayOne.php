<?php
namespace App\Http\Services\Callbacks;

use App\Http\Services\Gateways\Config\GatewayOne as GatewayConfig;
use App\Http\Validators\GatewayOnePayment;
use App\Models\Payment;
use Illuminate\Http\Response;

class GatewayOne implements CallbackGateway
{
    public function changeStatus(array $payment): \Illuminate\Http\JsonResponse
    {
        $validateResult = GatewayOnePayment::validate($payment);
        if (!$validateResult['status']) {
            return response()->json([
                'status' => 'failed',
                'error' => $validateResult['errors'],
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!Payment::updateStatus(
            $payment['payment_id'],
            GatewayConfig::GATEWAY_NAME,
            $payment['status'],
            $payment['timestamp'])
        ) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Update error',
            ]);
        }

        return response()->json([
            'status' => 'ok',
            'message' => 'Update successful',
        ]);
    }
}
