<?php
namespace App\Http\Services\Gateways\Config;

class GatewayTwo extends BaseGatewayConfig
{
    public const string GATEWAY_NAME = "gatewayTwo";
    private const string GATEWAY_APP_ID_FIELD = "app_id";
    private const string GATEWAY_APP_KEY_FIELD = "app_key";
    private const string GATEWAY_APP_DAILY_LIMIT_FIELD = "daily_limit";
    private const string GATEWAY_APP_URL_FIELD = "url";

    public function __construct() {
        $this->config = $this->getGatewayData(self::GATEWAY_NAME);
    }

    public function getId(): int 
    {
        return $this->config[self::GATEWAY_APP_ID_FIELD];
    }

    public function getKey(): string
    {
        return $this->config[self::GATEWAY_APP_KEY_FIELD];
    }

    public function getLimit(): int
    {
        return $this->config[self::GATEWAY_APP_DAILY_LIMIT_FIELD];
    }

    public function getUrl(): string
    {
        return $this->config[self::GATEWAY_APP_URL_FIELD];
    }

    public function getName(): string
    {
        return self::GATEWAY_NAME;
    }
}
