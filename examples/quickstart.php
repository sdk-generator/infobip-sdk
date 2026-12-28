<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \InfobipSDK\Api\N2fa\Resource2\ApplicationsApi;
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;

$url = getenv('INFOBIP_BASE_URL') ?: throw new RuntimeException('Set INFOBIP_BASE_URL.');
$key = getenv('INFOBIP_API_KEY') ?: throw new RuntimeException('Set INFOBIP_API_KEY.');
$connector = new Connector(
    $url,
    http_errors: true,
    security: new Security(['APIKeyHeader' => ApiKey::header('Authorization', 'App ' . $key)]),
);

$applications = ApplicationsApi::get(connector: $connector);
echo count($applications), " applications\n";
