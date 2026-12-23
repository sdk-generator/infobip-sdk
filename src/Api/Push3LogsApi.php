<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogPushOutboundContent};
use \InfobipSDK\Query\GetOutboundPushMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push3LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundPushMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogPushOutboundContent {
        /** @var LogResponseLogPushOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/3/logs',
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
            responses: [200 => LogResponseLogPushOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
