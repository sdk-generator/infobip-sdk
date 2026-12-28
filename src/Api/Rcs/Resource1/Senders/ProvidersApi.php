<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource1\Senders;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RcsCountryProvidersPageResponse};
use \InfobipSDK\Query\Rcs\Resource1\Senders\Providers\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProvidersApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): RcsCountryProvidersPageResponse {
        /** @var RcsCountryProvidersPageResponse $result */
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
            responses: [200 => RcsCountryProvidersPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
