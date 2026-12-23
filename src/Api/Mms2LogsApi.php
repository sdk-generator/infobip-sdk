<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError,
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bLogResponseMmsUnificationLogMmsOutboundContent
};
use \InfobipSDK\Query\GetOutboundMmsMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Mms2LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundMmsMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bLogResponseMmsUnificationLogMmsOutboundContent {
        /** @var Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bLogResponseMmsUnificationLogMmsOutboundContent $result */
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
            responses: [200 => Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bLogResponseMmsUnificationLogMmsOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
