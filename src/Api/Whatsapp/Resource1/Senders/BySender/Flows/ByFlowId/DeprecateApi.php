<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\Deprecate;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeprecateApi extends InfobipSDK
{
    public static function postBySenderAndFlowId(
        Deprecate $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/flows/{flowId}/deprecate',
            path: $path,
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
