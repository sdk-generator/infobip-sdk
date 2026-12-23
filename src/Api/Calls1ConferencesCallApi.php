<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference,
    C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall,
    E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N02ec6d748bd9b366e5aeae1eaf03d6007ae57830d7d55344122f68a2478c9f84UpdateCallRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse,
    N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40AddExistingCallRequest,
    N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40AddNewCallRequest
};
use \InfobipSDK\Path\CallIdConferenceIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1ConferencesCallApi extends InfobipSDK
{
    public static function postByConferenceId(
        string $conferenceId,
        N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40AddNewCallRequest $body,
        ?Connector $connector = null,
    ): C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall {
        /** @var C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall $result */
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
            responses: [200 => C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByConferenceIdAndCallId(
        CallIdConferenceIdPath $path,
        ?Connector $connector = null,
    ): N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse {
        /** @var N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse $result */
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
            responses: [200 => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConferenceIdAndCallId(
        CallIdConferenceIdPath $path,
        N02ec6d748bd9b366e5aeae1eaf03d6007ae57830d7d55344122f68a2478c9f84UpdateCallRequest $body,
        ?Connector $connector = null,
    ): N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse {
        /** @var N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse $result */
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
            responses: [200 => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ActionResponse::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByConferenceIdAndCallId(
        CallIdConferenceIdPath $path,
        N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40AddExistingCallRequest|null $body = null,
        ?Connector $connector = null,
    ): C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference {
        /** @var C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference $result */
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
            responses: [200 => C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
