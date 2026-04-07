<?php

namespace App\Listeners;

use App\Events\GatewayOnePaymentStatusChanged;
use App\Http\Services\Gateways\GatewayOne;

class SendGatewayOnePaymentData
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
    public function handle(GatewayOnePaymentStatusChanged $event)
    {
        (new GatewayOne())->sendPayment($event->payment);
    }
}
