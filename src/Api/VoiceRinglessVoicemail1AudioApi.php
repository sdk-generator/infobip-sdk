<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponse,
    C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioUploadResponse, UploadRinglessAudioBody
};
use \InfobipSDK\Query\GetRinglessAudioFilesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class VoiceRinglessVoicemail1AudioApi extends InfobipSDK
{
    public static function get(
        ?GetRinglessAudioFilesQuery $query = null,
        ?Connector $connector = null,
    ): C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponse {
        /** @var C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/voice/ringless-voicemail/1/audio',
            query: $query,
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        UploadRinglessAudioBody $body,
        ?Connector $connector = null,
    ): C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioUploadResponse {
        /** @var C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioUploadResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/voice/ringless-voicemail/1/audio',
            body: $body,
            contentType: 'multipart/form-data',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [201 => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioUploadResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAudioId(
        string $audioId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/voice/ringless-voicemail/1/audio/{audioId}',
            path: new UriParams(['audioId' => $audioId]),
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [204 => null, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
