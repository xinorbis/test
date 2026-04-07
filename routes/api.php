<?php

use App\Http\Controllers\Callbacks\CallbackOneController;
use App\Http\Controllers\Callbacks\CallbackTwoController;
use App\Http\Controllers\Gateways\GatewayTwoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Gateways\GatewayOneController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('gateway/one')->group(function() {
    Route::get('change-payment-status', [GatewayOneController::class, 'changePaymentStatus']);
    Route::post('receive-payment-data', [CallbackOneController::class, 'receivePaymentData'])
        ->middleware('gateway-one');
});

Route::prefix('gateway/two')->group(function() {
    Route::get('change-payment-status', [GatewayTwoController::class, 'changePaymentStatus']);
    Route::post('receive-payment-data', [CallbackTwoController::class, 'receivePaymentData'])
        ->middleware('gateway-two');
});
