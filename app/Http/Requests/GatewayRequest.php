<?php

namespace App\Http\Requests;

abstract class GatewayRequest
{
    protected string $status;
    protected int $amount;
    protected int $amountPaid;

    protected function toArray(): array
    {
        $result = [];

        foreach ($this as $key => $value) {
            $result[$key] = $value;
        }

        return $result;
    }
}