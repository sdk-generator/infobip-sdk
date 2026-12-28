<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Conferences\ByConferenceId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ConferenceRecordingRequest, WhatsappApiException};
use \InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Answer\Post\ActionResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StartRecordingApi extends InfobipSDK
{
    public static function postByConferenceId(
        string $conferenceId,
        ConferenceRecordingRequest $body,
        ?Connector $connector = null,
    ): ActionResponse {
        /** @var ActionResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/conferences/{conferenceId}/start-recording',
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
            responses: [200 => ActionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
