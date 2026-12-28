<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Messenger\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, GetAdAccountsResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AdAccountsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetAdAccountsResponse {
        /** @var GetAdAccountsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/messenger/1/ad-accounts',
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
            responses: [200 => GetAdAccountsResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
