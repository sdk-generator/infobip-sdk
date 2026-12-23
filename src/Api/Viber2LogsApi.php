<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488LogResponseLogViberOutboundContent
};
use \InfobipSDK\Query\GetOutboundViberMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Viber2LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundViberMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488LogResponseLogViberOutboundContent {
        /** @var N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488LogResponseLogViberOutboundContent $result */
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
            responses: [200 => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488LogResponseLogViberOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
