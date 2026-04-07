<?php

namespace App\Http\Services\Signers;

use App\Http\Services\Gateways\Config\GatewayTwo;

class TwoSigner extends BaseSigner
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
        $this->sign = implode('.', $this->signingData);
    }

    private function addAppId(): void
    {
        $gatewayConfig = new GatewayTwo();
        $this->sign .= $gatewayConfig->getKey();
    }

    private function getHash(): void
    {
        $this->sign = hash('md5', $this->sign);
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
