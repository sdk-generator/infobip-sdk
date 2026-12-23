<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogInstagramDmOutboundContent};
use \InfobipSDK\Query\GetOutboundInstagramMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Instagram1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundInstagramMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogInstagramDmOutboundContent {
        /** @var LogResponseLogInstagramDmOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/instagram/1/logs',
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
            responses: [200 => LogResponseLogInstagramDmOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
