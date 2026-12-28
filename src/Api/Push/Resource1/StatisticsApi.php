<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Push\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, StatisticsResponse, WhatsappApiException};
use \InfobipSDK\Query\Push\Resource1\Statistics\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatisticsApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): StatisticsResponse {
        /** @var StatisticsResponse $result */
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
            responses: [200 => StatisticsResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
