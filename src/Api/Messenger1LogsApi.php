<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0LogResponseLogFacebookOutboundContent
};
use \InfobipSDK\Query\GetOutboundMessengerMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Messenger1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundMessengerMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0LogResponseLogFacebookOutboundContent {
        /** @var N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0LogResponseLogFacebookOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/messenger/1/logs',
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
            responses: [200 => N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0LogResponseLogFacebookOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
