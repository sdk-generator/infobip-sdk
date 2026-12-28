<?php
declare(strict_types=1);

namespace InfobipSDK\Api\OpenChannel\Resource1\Messages;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, OpenChannelMessageRequest, OpenChannelMessageResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InboundApi extends InfobipSDK
{
    public static function post(
        OpenChannelMessageRequest $body,
        ?Connector $connector = null,
    ): OpenChannelMessageResponse {
        /** @var OpenChannelMessageResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/open-channel/1/messages/inbound',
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
            responses: [200 => OpenChannelMessageResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
