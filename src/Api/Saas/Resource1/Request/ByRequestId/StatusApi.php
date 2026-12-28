<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Saas\Resource1\Request\ByRequestId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RequestStatusResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusApi extends InfobipSDK
{
    public static function getByRequestId(
        string $requestId,
        ?Connector $connector = null,
    ): RequestStatusResponse {
        /** @var RequestStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/saas/1/request/{requestId}/status',
            path: new UriParams(['requestId' => $requestId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => RequestStatusResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
