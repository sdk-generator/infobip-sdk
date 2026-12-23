<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingResponse,
    N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102WebrtcRecordingPageResponse
};
use \InfobipSDK\Query\{GetWebrtcRecordingsQuery, LocationQuery410471f8};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Webrtc1RecordingsApi extends InfobipSDK
{
    public static function get(
        ?GetWebrtcRecordingsQuery $query = null,
        ?Connector $connector = null,
    ): N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102WebrtcRecordingPageResponse {
        /** @var N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102WebrtcRecordingPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/webrtc/1/recordings',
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
            responses: [200 => N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102WebrtcRecordingPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?LocationQuery410471f8 $query = null,
        ?Connector $connector = null,
    ): N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingResponse {
        /** @var N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/webrtc/1/recordings/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
