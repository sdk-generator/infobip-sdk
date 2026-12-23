<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, ApiException4, Send2faPinCodeOverSmsBody, Send2faPinCodeOverSmsResponse200,
    Send2faPinCodeOverSmsResponse2002
};
use \InfobipSDK\Enums\Send2faPinCodeOverSmsContentType;
use \InfobipSDK\Query\Send2faPinCodeOverSmsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class N2fa2PinApi extends InfobipSDK
{
    public static function post(
        Send2faPinCodeOverSmsBody|null $body = null,
        ?Send2faPinCodeOverSmsQuery $query = null,
        ?Send2faPinCodeOverSmsContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Send2faPinCodeOverSmsResponse200|Send2faPinCodeOverSmsResponse2002 {
        $connector = self::connection($connector);
        /** @var Send2faPinCodeOverSmsResponse200|Send2faPinCodeOverSmsResponse2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/pin',
            query: $query,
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
            responses: [200 => ['application/json' => Send2faPinCodeOverSmsResponse200::class, 'application/xml' => Send2faPinCodeOverSmsResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
