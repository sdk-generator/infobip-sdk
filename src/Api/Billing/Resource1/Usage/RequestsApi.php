<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Billing\Resource1\Usage;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RequestInfo};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RequestsApi extends InfobipSDK
{
    public static function getByRequestId(
        string $requestId,
        ?Connector $connector = null,
    ): RequestInfo {
        /** @var RequestInfo $result */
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
            responses: [200 => RequestInfo::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
