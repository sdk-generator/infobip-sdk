<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ApiReportsResponse2};
use \InfobipSDK\Query\GetPushReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetPushReportsQuery $query = null,
        ?Connector $connector = null,
    ): ApiReportsResponse2 {
        /** @var ApiReportsResponse2 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/reports',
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
            responses: [200 => ApiReportsResponse2::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
