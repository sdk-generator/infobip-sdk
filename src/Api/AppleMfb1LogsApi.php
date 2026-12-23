<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14LogResponseLogAppleMfbOutboundContent
};
use \InfobipSDK\Query\GetOutboundAppleMfbMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AppleMfb1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundAppleMfbMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14LogResponseLogAppleMfbOutboundContent {
        /** @var N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14LogResponseLogAppleMfbOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/apple-mfb/1/logs',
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
            responses: [200 => N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14LogResponseLogAppleMfbOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
