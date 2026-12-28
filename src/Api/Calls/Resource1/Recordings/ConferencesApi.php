<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Recordings;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ConferenceRecordingPage, PublicConferenceRecording, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\Recordings\Conferences\Get;
use \InfobipSDK\Query\Calls\Resource1\Recordings\Conferences\ByConferenceId\{Delete, Get as ByConferenceIdGet};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConferencesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ConferenceRecordingPage {
        /** @var ConferenceRecordingPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/conferences',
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
            responses: [200 => ConferenceRecordingPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByConferenceId(
        string $conferenceId,
        ?Delete $query = null,
        ?Connector $connector = null,
    ): PublicConferenceRecording {
        /** @var PublicConferenceRecording $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/recordings/conferences/{conferenceId}',
            path: new UriParams(['conferenceId' => $conferenceId]),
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
            responses: [200 => PublicConferenceRecording::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConferenceId(
        string $conferenceId,
        ?ByConferenceIdGet $query = null,
        ?Connector $connector = null,
    ): PublicConferenceRecording {
        /** @var PublicConferenceRecording $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/conferences/{conferenceId}',
            path: new UriParams(['conferenceId' => $conferenceId]),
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
            responses: [200 => PublicConferenceRecording::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
