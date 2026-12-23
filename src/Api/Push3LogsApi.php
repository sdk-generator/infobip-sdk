<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContent
};
use \InfobipSDK\Query\GetOutboundPushMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push3LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundPushMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContent {
        /** @var Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContent $result */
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
            responses: [200 => Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
