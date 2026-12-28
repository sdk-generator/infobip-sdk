<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Push\Resource3;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PushUnificationRequest, PushUnificationResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MessagesApi extends InfobipSDK
{
    public static function post(
        PushUnificationRequest $body,
        ?Connector $connector = null,
    ): PushUnificationResponse {
        /** @var PushUnificationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/push/3/messages',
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
            responses: [200 => PushUnificationResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
