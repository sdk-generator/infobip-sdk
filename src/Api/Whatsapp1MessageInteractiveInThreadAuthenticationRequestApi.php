<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, InteractiveInThreadAuthenticationRequestMessage, SingleMessageInfo3};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1MessageInteractiveInThreadAuthenticationRequestApi extends InfobipSDK
{
    public static function post(
        InteractiveInThreadAuthenticationRequestMessage $body,
        ?Connector $connector = null,
    ): SingleMessageInfo3 {
        /** @var SingleMessageInfo3 $result */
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
            responses: [200 => SingleMessageInfo3::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
