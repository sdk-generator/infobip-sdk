<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogViberBotOutboundContent};
use \InfobipSDK\Query\GetOutboundViberBotMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ViberBot1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundViberBotMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogViberBotOutboundContent {
        /** @var LogResponseLogViberBotOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/viber-bot/1/logs',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => LogResponseLogViberBotOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
