<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, ApiException4, Send2faPinCodeOverVoiceBody, Send2faPinCodeOverVoiceResponse200,
    Send2faPinCodeOverVoiceResponse2002
};
use \InfobipSDK\Enums\Send2faPinCodeOverVoiceContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class N2fa2PinVoiceApi extends InfobipSDK
{
    public static function post(
        Send2faPinCodeOverVoiceBody|null $body = null,
        ?Send2faPinCodeOverVoiceContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Send2faPinCodeOverVoiceResponse200|Send2faPinCodeOverVoiceResponse2002 {
        $connector = self::connection($connector);
        /** @var Send2faPinCodeOverVoiceResponse200|Send2faPinCodeOverVoiceResponse2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/pin/voice',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Send2faPinCodeOverVoiceResponse200::class, 'application/xml' => Send2faPinCodeOverVoiceResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
