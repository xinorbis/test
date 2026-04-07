<?php

namespace App\Http\Requests;

use App\Http\Services\Gateways\Config\GatewayTwo;
use App\Http\Services\Signers\TwoSigner;
use App\Models\GatewayPayment;

class GatewayTwoRequest extends GatewayRequest
{
    protected int $project;
    protected int $invoice;
    protected $rand;
    protected string $sign;

    public function __construct(GatewayPayment $payment) {
        $gateway = new GatewayTwo();

        $this->project = $gateway->getId();
        $this->invoice = $payment->payment_id;
        $this->status = $payment->status;
        $this->amount = $payment->amount;
        $this->amountPaid = $payment->amount_paid;
        $this->rand = uniqid();
        $this->sign = (new TwoSigner($this->toArray()))->getSign();
    }

    public function getRequestData(): array
    {
        $data = $this->toArray();
        $data['amount_paid'] = $this->amountPaid;
        unset($data['amountPaid']);

        return $data;
    }
}