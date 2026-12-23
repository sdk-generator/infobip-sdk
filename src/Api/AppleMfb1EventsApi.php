<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbEventRequest,
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponse56ac8f32454aa5b2
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AppleMfb1EventsApi extends InfobipSDK
{
    public static function post(
        N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbEventRequest $body,
        ?Connector $connector = null,
    ): N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponse56ac8f32454aa5b2 {
        /** @var N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponse56ac8f32454aa5b2 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/apple-mfb/1/events',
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
            responses: [200 => N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponse56ac8f32454aa5b2::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
