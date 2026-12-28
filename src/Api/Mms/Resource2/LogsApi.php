<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Mms\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseMmsUnificationLogMmsOutboundContent};
use \InfobipSDK\Query\Mms\Resource2\Logs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): LogResponseMmsUnificationLogMmsOutboundContent {
        /** @var LogResponseMmsUnificationLogMmsOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mms/2/logs',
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
            responses: [200 => LogResponseMmsUnificationLogMmsOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
