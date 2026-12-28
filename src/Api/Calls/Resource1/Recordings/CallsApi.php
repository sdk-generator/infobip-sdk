<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Recordings;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CallRecordingPage, PublicCallRecording, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\Recordings\Calls\Get;
use \InfobipSDK\Query\Calls\Resource1\Recordings\Calls\ByCallId\{Delete, Get as ByCallIdGet};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CallsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): CallRecordingPage {
        /** @var CallRecordingPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/calls',
            query: $query,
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
            responses: [200 => CallRecordingPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCallId(
        string $callId,
        ?Delete $query = null,
        ?Connector $connector = null,
    ): PublicCallRecording {
        /** @var PublicCallRecording $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/recordings/calls/{callId}',
            path: new UriParams(['callId' => $callId]),
            query: $query,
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
            responses: [200 => PublicCallRecording::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCallId(
        string $callId,
        ?ByCallIdGet $query = null,
        ?Connector $connector = null,
    ): PublicCallRecording {
        /** @var PublicCallRecording $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/calls/{callId}',
            path: new UriParams(['callId' => $callId]),
            query: $query,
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
            responses: [200 => PublicCallRecording::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
