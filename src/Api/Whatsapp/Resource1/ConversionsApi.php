<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ConversionEventRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConversionsApi extends InfobipSDK
{
    public static function post(
        ConversionEventRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/conversions',
            body: $body,
            contentType: 'application/json',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
