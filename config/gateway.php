<?php

return [
    'gatewayOne' => [
        'merchant_id' => 6,
        'merchant_key' => 'KaTf5tZYHx4v7pgZ',
        'daily_limit' => 1000,
        'url' => 'http://host.docker.internal/api/gateway/one/receive-payment-data',
    ],
    'gatewayTwo' => [
        'app_id' => 816,
        'app_key' => 'rTaasVHeteGbhwBx',
        'daily_limit' => 2000,
        'url' => 'http://host.docker.internal/api/gateway/two/receive-payment-data',
    ]
];
