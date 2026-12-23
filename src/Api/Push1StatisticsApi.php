<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    A381f86553e288851808282b347a5f8bd7ba34b9b6feb33f5946feb4892476beStatisticsResponse, ApiException,
    N77db2635bc301813b34d9bf25b46b5eb0b93ccf4142ac82fa2d80980d0455bebApiException
};
use \InfobipSDK\Query\GetPushStatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1StatisticsApi extends InfobipSDK
{
    public static function get(
        GetPushStatisticsQuery $query,
        ?Connector $connector = null,
    ): A381f86553e288851808282b347a5f8bd7ba34b9b6feb33f5946feb4892476beStatisticsResponse {
        /** @var A381f86553e288851808282b347a5f8bd7ba34b9b6feb33f5946feb4892476beStatisticsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/statistics',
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
            responses: [200 => A381f86553e288851808282b347a5f8bd7ba34b9b6feb33f5946feb4892476beStatisticsResponse::class, 400 => N77db2635bc301813b34d9bf25b46b5eb0b93ccf4142ac82fa2d80980d0455bebApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
