<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2RequestInfo};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Billing1UsageRequestsApi extends InfobipSDK
{
    public static function getByRequestId(
        string $requestId,
        ?Connector $connector = null,
    ): N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2RequestInfo {
        /** @var N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2RequestInfo $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing/1/usage/requests/{requestId}',
            path: new UriParams(['requestId' => $requestId]),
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
            responses: [200 => N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2RequestInfo::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
