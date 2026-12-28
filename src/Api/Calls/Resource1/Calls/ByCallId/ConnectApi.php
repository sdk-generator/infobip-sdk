<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Calls\ByCallId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ConferenceAndCall, ConnectWithNewCallRequest, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConnectApi extends InfobipSDK
{
    public static function postByCallId(
        string $callId,
        ConnectWithNewCallRequest $body,
        ?Connector $connector = null,
    ): ConferenceAndCall {
        /** @var ConferenceAndCall $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/calls/{callId}/connect',
            path: new UriParams(['callId' => $callId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ConferenceAndCall::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
