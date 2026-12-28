<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Message;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkMessage, WhatsappApiException};
use \InfobipSDK\DTOs\Whatsapp\Resource1\Message\Template\Post\BulkMessageInfo;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TemplateApi extends InfobipSDK
{
    public static function post(
        BulkMessage $body,
        ?Connector $connector = null,
    ): BulkMessageInfo {
        /** @var BulkMessageInfo $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/message/template',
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
