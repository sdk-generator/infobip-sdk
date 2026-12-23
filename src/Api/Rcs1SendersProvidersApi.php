<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponse
};
use \InfobipSDK\Query\GetRcsAvailableProvidersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Rcs1SendersProvidersApi extends InfobipSDK
{
    public static function get(
        ?GetRcsAvailableProvidersQuery $query = null,
        ?Connector $connector = null,
    ): C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponse {
        /** @var C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/1/senders/providers',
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
            responses: [200 => C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
