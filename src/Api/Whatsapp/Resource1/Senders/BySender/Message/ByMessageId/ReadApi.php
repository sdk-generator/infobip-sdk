<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender\Message\ByMessageId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, MarkAsReadErrorResponse};
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Message\ByMessageId\Read;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReadApi extends InfobipSDK
{
    public static function postBySenderAndMessageId(
        Read $path,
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
            responses: [204 => null, 400 => MarkAsReadErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
