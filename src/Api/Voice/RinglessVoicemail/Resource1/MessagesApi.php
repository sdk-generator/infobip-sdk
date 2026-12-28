<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Voice\RinglessVoicemail\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, SendRequest};
use \InfobipSDK\DTOs\Voice\RinglessVoicemail\Resource1\Messages\Post\SendResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MessagesApi extends InfobipSDK
{
    public static function post(
        SendRequest $body,
        ?Connector $connector = null,
    ): SendResponse {
        /** @var SendResponse $result */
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
            responses: [202 => SendResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
