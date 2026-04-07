<?php

namespace App\Http\Requests;

use App\Http\Services\Gateways\Config\GatewayOne;
use App\Http\Services\Signers\OneSigner;
use App\Models\GatewayPayment;

class GatewayOneRequest extends GatewayRequest
{
    protected int $merchantId;
    protected int $paymentId;
    protected $timestamp;
    protected string $sign;

    public function __construct(GatewayPayment $payment) {
        $gateway = new GatewayOne();

        $this->merchantId = $gateway->getId();
        $this->paymentId = $payment->payment_id;
        $this->status = $payment->status;
        $this->amount = $payment->amount;
        $this->amountPaid = $payment->amount_paid;
        $this->timestamp = $payment->status_updated_at->timestamp;
        $this->sign = (new OneSigner($this->toArray()))->getSign();
    }

    public function getRequestData(): array
    {
        $data = $this->toArray();
        $data['merchant_id'] = $this->merchantId;
        $data['payment_id'] = $this->paymentId;
        $data['amount_paid'] = $this->amountPaid;
        unset($data['merchantId'], $data['paymentId'], $data['amountPaid']);

        return $data;
    }
}