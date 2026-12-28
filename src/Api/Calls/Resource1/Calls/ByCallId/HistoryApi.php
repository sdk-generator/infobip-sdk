<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Calls\ByCallId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CallLog, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class HistoryApi extends InfobipSDK
{
    public static function getByCallId(
        string $callId,
        ?Connector $connector = null,
    ): CallLog {
        /** @var CallLog $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/calls/{callId}/history',
            path: new UriParams(['callId' => $callId]),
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
            responses: [200 => CallLog::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
