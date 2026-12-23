<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980EnableWhatsAppVoiceRequest
};
use \InfobipSDK\Path\SenderPath3ff536b8;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersCallsEnableApi extends InfobipSDK
{
    public static function postBySender(
        SenderPath3ff536b8 $path,
        N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980EnableWhatsAppVoiceRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/calls/enable',
            path: $path,
            body: $body,
            contentType: 'application/json',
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
