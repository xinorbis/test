<?php

namespace App\Http\Services\Gateways\Config;

abstract class BaseGatewayConfig
{
    protected array $config = [];

    protected function getGatewayData(string $gateway): array
    {
        $config = config("gateway.$gateway");

        if (!$config) {
            throw new \Exception("Gateway configs  not found");
        }

        return $config;
    }

    abstract public function getId(): int;

    abstract public function getKey(): string;

    abstract public function getLimit(): int;

    abstract public function getUrl(): string;

    abstract public function getName(): string;
}
