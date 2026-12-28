<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Bots\Resource1\Testing\ByTestId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StopApi extends InfobipSDK
{
    public static function postByTestId(
        int $testId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/bots/1/testing/{testId}/stop',
            path: new UriParams(['testId' => $testId]),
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
            responses: [204 => null, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
