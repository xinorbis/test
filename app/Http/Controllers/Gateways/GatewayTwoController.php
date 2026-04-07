<?php
namespace App\Http\Controllers\Gateways;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Services\Gateways\GatewayTwo;
use Illuminate\Http\Response;

class GatewayTwoController extends Controller
{
    public function __construct(private GatewayTwo $gateway) {
    }

    public function changePaymentStatus(Request $request)
    {
        $this->gateway->changeStatus();

        // Для упрощения без обработки ответов
        return response()->json([
            'status' => 'ok',
            'message' => 'Payment status changed',
        ], Response::HTTP_OK);
    }
}
