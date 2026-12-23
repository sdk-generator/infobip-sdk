<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cApiReportsResponse,
    N77db2635bc301813b34d9bf25b46b5eb0b93ccf4142ac82fa2d80980d0455bebApiException
};
use \InfobipSDK\Query\GetPushReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetPushReportsQuery $query = null,
        ?Connector $connector = null,
    ): Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cApiReportsResponse {
        /** @var Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cApiReportsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/reports',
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
            responses: [200 => Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cApiReportsResponse::class, 400 => N77db2635bc301813b34d9bf25b46b5eb0b93ccf4142ac82fa2d80980d0455bebApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
