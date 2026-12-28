<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender\Calls;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Calls\Disable;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DisableApi extends InfobipSDK
{
    public static function postBySender(
        Disable $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/calls/disable',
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
