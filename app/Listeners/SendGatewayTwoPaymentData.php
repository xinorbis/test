<?php

namespace App\Listeners;

use App\Http\Services\Gateways\GatewayTwo;

class SendGatewayTwoPaymentData
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        (new GatewayTwo())->sendPayment($event->payment);
    }
}
