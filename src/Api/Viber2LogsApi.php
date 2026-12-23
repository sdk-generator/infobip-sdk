<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogViberOutboundContent};
use \InfobipSDK\Query\GetOutboundViberMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Viber2LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundViberMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogViberOutboundContent {
        /** @var LogResponseLogViberOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/viber/2/logs',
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
            responses: [200 => LogResponseLogViberOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
