<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsEventRequest,
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ResponseEnvelopeMessageResponseM9f25788b0f125dfd
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Rcs1EventsApi extends InfobipSDK
{
    public static function post(
        B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsEventRequest $body,
        ?Connector $connector = null,
    ): B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ResponseEnvelopeMessageResponseM9f25788b0f125dfd {
        /** @var B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ResponseEnvelopeMessageResponseM9f25788b0f125dfd $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rcs/1/events',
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
            responses: [200 => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ResponseEnvelopeMessageResponseM9f25788b0f125dfd::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
