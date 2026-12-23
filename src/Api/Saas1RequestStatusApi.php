<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Saas1RequestStatusApi extends InfobipSDK
{
    public static function getByRequestId(
        string $requestId,
        ?Connector $connector = null,
    ): F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponse {
        /** @var F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponse $result */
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
            responses: [200 => F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
