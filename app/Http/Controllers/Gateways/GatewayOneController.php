<?php
namespace App\Http\Controllers\Gateways;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Services\Gateways\GatewayOne;
use Illuminate\Http\Response;

class GatewayOneController extends Controller
{
    public function __construct(private GatewayOne $gateway) {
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
