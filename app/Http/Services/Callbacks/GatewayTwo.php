<?php
namespace App\Http\Services\Callbacks;

use App\Http\Services\Gateways\Config\GatewayTwo as GatewayConfig;
use App\Http\Validators\GatewayTwoPayment;
use App\Models\Payment;
use Illuminate\Http\Response;

class GatewayTwo implements CallbackGateway
{
    public function changeStatus(array $payment): \Illuminate\Http\JsonResponse
    {
        $validateResult = GatewayTwoPayment::validate($payment);
        if (!$validateResult['status']) {
            return response()->json([
                'status' => 'failed',
                'error' => $validateResult['errors'],
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!Payment::updateStatus(
            $payment['invoice'],
            GatewayConfig::GATEWAY_NAME,
            $payment['status'],
            now()->getTimestamp())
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
