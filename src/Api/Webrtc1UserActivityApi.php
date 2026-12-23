<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, Dc38425c131b95e4c45181495294ce145519edf2a5db70e09ac8bc816d8bcebaUserActivityPageResponse
};
use \InfobipSDK\Query\GetUserActivityQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Webrtc1UserActivityApi extends InfobipSDK
{
    public static function get(
        GetUserActivityQuery $query,
        ?Connector $connector = null,
    ): Dc38425c131b95e4c45181495294ce145519edf2a5db70e09ac8bc816d8bcebaUserActivityPageResponse {
        /** @var Dc38425c131b95e4c45181495294ce145519edf2a5db70e09ac8bc816d8bcebaUserActivityPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/webrtc/1/user-activity',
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
            responses: [200 => Dc38425c131b95e4c45181495294ce145519edf2a5db70e09ac8bc816d8bcebaUserActivityPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
