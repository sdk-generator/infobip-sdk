<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Viber\Resource1\Message;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkTextMessage, WhatsappApiException};
use \InfobipSDK\DTOs\Viber\Resource1\Message\Text\Post\BulkMessageInfo;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TextApi extends InfobipSDK
{
    public static function post(
        BulkTextMessage $body,
        ?Connector $connector = null,
    ): BulkMessageInfo {
        /** @var BulkMessageInfo $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/viber/1/message/text',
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
            responses: [200 => BulkMessageInfo::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
