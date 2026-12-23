<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContent
};
use \InfobipSDK\Query\GetOutboundSmsMessageLogsV3Query;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms3LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundSmsMessageLogsV3Query $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContent {
        $connector = self::connection($connector);
        /** @var N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/3/logs',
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
            responses: [200 => ['application/json' => N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContent::class, 'application/xml' => N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContent::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
