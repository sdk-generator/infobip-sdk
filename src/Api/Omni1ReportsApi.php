<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DeliveryReports9};
use \InfobipSDK\Query\GetOmniFailoverDeliveryReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Omni1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetOmniFailoverDeliveryReportsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): DeliveryReports9 {
        $connector = self::connection($connector);
        /** @var DeliveryReports9 $result */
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
            responses: [200 => ['application/json' => DeliveryReports9::class, 'application/xml' => DeliveryReports9::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
