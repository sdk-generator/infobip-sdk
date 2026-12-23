<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogTikTokOutboundMessageContent};
use \InfobipSDK\Query\GetOutboundTiktokMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Tiktok1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundTiktokMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogTikTokOutboundMessageContent {
        /** @var LogResponseLogTikTokOutboundMessageContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tiktok/1/logs',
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
            responses: [200 => LogResponseLogTikTokOutboundMessageContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
