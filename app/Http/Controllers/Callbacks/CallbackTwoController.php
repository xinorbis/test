<?php
namespace App\Http\Controllers\Callbacks;

use App\Http\Controllers\Controller;
use App\Http\Services\Callbacks\GatewayTwo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CallbackTwoController extends Controller
{
    public function __construct(private GatewayTwo $gateway) {
    }

    public function receivePaymentData(Request $request)
    {
        $payment = $request->all();

        Log::info($request->header('Authorization'));

        return $this->gateway->changeStatus($payment);
    }
}
