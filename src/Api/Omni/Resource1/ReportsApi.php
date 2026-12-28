<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Omni\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\DTOs\Omni\Resource1\Reports\Get\DeliveryReports;
use \InfobipSDK\Query\Omni\Resource1\Reports\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class ReportsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): DeliveryReports {
        $connector = self::connection($connector);
        /** @var DeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/omni/1/reports',
            query: $query,
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => ['application/json' => DeliveryReports::class, 'application/xml' => DeliveryReports::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
