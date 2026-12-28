<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource4;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseEmailUnificationLog};
use \InfobipSDK\Query\Email\Resource4\Logs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): LogResponseEmailUnificationLog {
        /** @var LogResponseEmailUnificationLog $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/4/logs',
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
            responses: [200 => LogResponseEmailUnificationLog::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
