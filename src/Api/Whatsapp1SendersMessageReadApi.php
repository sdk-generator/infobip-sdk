<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2MarkAsReadErrorResponse
};
use \InfobipSDK\Path\MessageIdSenderPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersMessageReadApi extends InfobipSDK
{
    public static function postBySenderAndMessageId(
        MessageIdSenderPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/message/{messageId}/read',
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
            responses: [204 => null, 400 => N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2MarkAsReadErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
