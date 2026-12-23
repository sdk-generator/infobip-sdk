<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, ApiException4, Send2faPinCodeOverEmailBody, Send2faPinCodeOverEmailResponse200,
    Send2faPinCodeOverEmailResponse2002
};
use \InfobipSDK\Enums\Send2faPinCodeOverEmailContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class N2fa2PinEmailApi extends InfobipSDK
{
    public static function post(
        Send2faPinCodeOverEmailBody|null $body = null,
        ?Send2faPinCodeOverEmailContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Send2faPinCodeOverEmailResponse200|Send2faPinCodeOverEmailResponse2002 {
        $connector = self::connection($connector);
        /** @var Send2faPinCodeOverEmailResponse200|Send2faPinCodeOverEmailResponse2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/pin/email',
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
            responses: [200 => ['application/json' => Send2faPinCodeOverEmailResponse200::class, 'application/xml' => Send2faPinCodeOverEmailResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
