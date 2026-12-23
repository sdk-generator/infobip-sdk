<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181LogResponseLogInstagramDmOutboundContent
};
use \InfobipSDK\Query\GetOutboundInstagramMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Instagram1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundInstagramMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181LogResponseLogInstagramDmOutboundContent {
        /** @var N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181LogResponseLogInstagramDmOutboundContent $result */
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
            responses: [200 => N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181LogResponseLogInstagramDmOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
