<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62LogResponseLogRcsOutboundMessageContent
};
use \InfobipSDK\Query\GetOutboundRcsMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Rcs2LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundRcsMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62LogResponseLogRcsOutboundMessageContent {
        /** @var B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62LogResponseLogRcsOutboundMessageContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/2/logs',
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
            responses: [200 => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62LogResponseLogRcsOutboundMessageContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
