<?php
namespace App\Http\Controllers\Callbacks;

use App\Http\Controllers\Controller;
use App\Http\Services\Callbacks\GatewayOne;
use Illuminate\Http\Request;

class CallbackOneController extends Controller
{
    public function __construct(private GatewayOne $gateway) {
    }

    public function receivePaymentData(Request $request)
    {
        $payment = $request->all();

        return $this->gateway->changeStatus($payment);
    }
}
