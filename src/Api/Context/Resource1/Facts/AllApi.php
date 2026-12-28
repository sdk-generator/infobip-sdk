<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Context\Resource1\Facts;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AllApi extends InfobipSDK
{
    public static function delete(
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/context/1/facts/all',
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
            responses: [204 => null, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
