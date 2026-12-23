<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException,
    Send2faPinCodeOverEmailBody, Send2faPinCodeOverEmailResponse200, Send2faPinCodeOverEmailResponse2002
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class N2fa2PinEmailApi extends InfobipSDK
{
    public static function post(
        Send2faPinCodeOverEmailBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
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
            responses: [200 => ['application/json' => Send2faPinCodeOverEmailResponse200::class, 'application/xml' => Send2faPinCodeOverEmailResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
