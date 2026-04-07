<?php

namespace App\Http\Services\Signers;

use App\Http\Services\Gateways\Config\GatewayOne;

class OneSigner extends BaseSigner
{
    public function __construct(array $data)
    {
        $this->signingData = $data;
    }

    private function sortFields(): void
    {
        ksort($this->signingData);
    }

    private function unionFields(): void
    {
        unset($this->signingData['sign']);
        $this->sign = implode(':', $this->signingData);
    }

    private function addAppId(): void
    {
        $gatewayConfig = new GatewayOne();
        $this->sign .= $gatewayConfig->getKey();
    }

    private function getHash(): void
    {
        $this->sign = hash('sha256', $this->sign);
    }

    public function getSign(): string
    {
        $this->sortFields();
        $this->unionFields();
        $this->addAppId();
        $this->getHash();

        return $this->sign;
    }
}
