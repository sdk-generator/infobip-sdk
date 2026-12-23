<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ResponseEnvelopeMessageResponseMessageResponseDetails14, TikTokEventRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Tiktok1EventsApi extends InfobipSDK
{
    public static function post(
        TikTokEventRequest $body,
        ?Connector $connector = null,
    ): ResponseEnvelopeMessageResponseMessageResponseDetails14 {
        /** @var ResponseEnvelopeMessageResponseMessageResponseDetails14 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/tiktok/1/events',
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
            responses: [200 => ResponseEnvelopeMessageResponseMessageResponseDetails14::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
