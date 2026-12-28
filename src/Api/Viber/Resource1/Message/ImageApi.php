<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Viber\Resource1\Message;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ViberImageMessage, WhatsappApiException};
use \InfobipSDK\DTOs\Viber\Resource1\Message\File\Post\SingleMessageInfo;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImageApi extends InfobipSDK
{
    public static function post(
        ViberImageMessage $body,
        ?Connector $connector = null,
    ): SingleMessageInfo {
        /** @var SingleMessageInfo $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/viber/1/message/image',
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
            responses: [200 => SingleMessageInfo::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
