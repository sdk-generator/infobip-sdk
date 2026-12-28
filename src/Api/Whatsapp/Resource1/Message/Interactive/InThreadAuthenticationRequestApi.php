<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Message\Interactive;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, InteractiveInThreadAuthenticationRequestMessage, WhatsappApiException};
use \InfobipSDK\DTOs\Whatsapp\Resource1\Message\Audio\Post\SingleMessageInfo;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InThreadAuthenticationRequestApi extends InfobipSDK
{
    public static function post(
        InteractiveInThreadAuthenticationRequestMessage $body,
        ?Connector $connector = null,
    ): SingleMessageInfo {
        /** @var SingleMessageInfo $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/message/interactive/in-thread-authentication-request',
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
