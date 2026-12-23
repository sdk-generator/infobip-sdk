<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7SendRequest,
    C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7SendResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VoiceRinglessVoicemail1MessagesApi extends InfobipSDK
{
    public static function post(
        C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7SendRequest $body,
        ?Connector $connector = null,
    ): C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7SendResponse {
        /** @var C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7SendResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/voice/ringless-voicemail/1/messages',
            body: $body,
            contentType: 'application/json',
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
            responses: [202 => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7SendResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
