<?php

namespace App\Http\Middleware;

use App\Http\Services\Signers\TwoSigner;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GatewayTwoTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $payment = $request->all();
        $calcSign = (new TwoSigner($payment))->getSign();
        $paymentSign = $request->header('Authorization');

        if ($calcSign != $paymentSign) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid signature',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
