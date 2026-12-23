<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogLineOaOutboundContent};
use \InfobipSDK\Query\GetOutboundLineOaMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LineOa1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundLineOaMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogLineOaOutboundContent {
        /** @var LogResponseLogLineOaOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/line-oa/1/logs',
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
            responses: [200 => LogResponseLogLineOaOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
