<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException,
    Send2faPinCodeOverSmsBody, Send2faPinCodeOverSmsResponse200, Send2faPinCodeOverSmsResponse2002
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\Send2faPinCodeOverSmsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class N2fa2PinApi extends InfobipSDK
{
    public static function post(
        Send2faPinCodeOverSmsBody|null $body = null,
        ?Send2faPinCodeOverSmsQuery $query = null,
        ?Create2faApplicationContentType $contentType = null,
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
            responses: [200 => ['application/json' => Send2faPinCodeOverSmsResponse200::class, 'application/xml' => Send2faPinCodeOverSmsResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
