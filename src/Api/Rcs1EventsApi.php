<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RcsEventRequest, ResponseEnvelopeMessageResponseMessageResponseDetails13};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Rcs1EventsApi extends InfobipSDK
{
    public static function post(
        RcsEventRequest $body,
        ?Connector $connector = null,
    ): ResponseEnvelopeMessageResponseMessageResponseDetails13 {
        /** @var ResponseEnvelopeMessageResponseMessageResponseDetails13 $result */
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
            responses: [200 => ResponseEnvelopeMessageResponseMessageResponseDetails13::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
