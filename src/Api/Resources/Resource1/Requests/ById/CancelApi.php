<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1\Requests\ById;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CancelApi extends InfobipSDK
{
    public static function postById(
        string $id,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/resources/1/requests/{id}/cancel',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
