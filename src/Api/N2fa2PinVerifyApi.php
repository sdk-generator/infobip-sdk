<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, ApiException4, Verify2faPhoneNumberBody, Verify2faPhoneNumberResponse200,
    Verify2faPhoneNumberResponse2002
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class N2fa2PinVerifyApi extends InfobipSDK
{
    public static function postByPinId(
        string $pinId,
        Verify2faPhoneNumberBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Verify2faPhoneNumberResponse200|Verify2faPhoneNumberResponse2002 {
        $connector = self::connection($connector);
        /** @var Verify2faPhoneNumberResponse200|Verify2faPhoneNumberResponse2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/pin/{pinId}/verify',
            path: new UriParams(['pinId' => $pinId]),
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
            responses: [200 => ['application/json' => Verify2faPhoneNumberResponse200::class, 'application/xml' => Verify2faPhoneNumberResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
