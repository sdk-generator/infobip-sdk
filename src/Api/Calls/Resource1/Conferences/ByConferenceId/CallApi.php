<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Conferences\ByConferenceId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    AddExistingCallRequest, AddNewCallRequest, ApiException, Conference, ConferenceAndCall, UpdateCallRequest,
    WhatsappApiException
};
use \InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Answer\Post\ActionResponse;
use \InfobipSDK\Path\Calls\Resource1\Conferences\ByConferenceId\Call\ByCallId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CallApi extends InfobipSDK
{
    public static function postByConferenceId(
        string $conferenceId,
        AddNewCallRequest $body,
        ?Connector $connector = null,
    ): ConferenceAndCall {
        /** @var ConferenceAndCall $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/conferences/{conferenceId}/call',
            path: new UriParams(['conferenceId' => $conferenceId]),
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
            responses: [200 => ConferenceAndCall::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByConferenceIdAndCallId(
        ByCallId $path,
        ?Connector $connector = null,
    ): ActionResponse {
        /** @var ActionResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/conferences/{conferenceId}/call/{callId}',
            path: $path,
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
            responses: [200 => ActionResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConferenceIdAndCallId(
        ByCallId $path,
        UpdateCallRequest $body,
        ?Connector $connector = null,
    ): ActionResponse {
        /** @var ActionResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/calls/1/conferences/{conferenceId}/call/{callId}',
            path: $path,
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
            responses: [200 => ActionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByConferenceIdAndCallId(
        ByCallId $path,
        AddExistingCallRequest|null $body = null,
        ?Connector $connector = null,
    ): Conference {
        /** @var Conference $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/conferences/{conferenceId}/call/{callId}',
            path: $path,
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
            responses: [200 => Conference::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
