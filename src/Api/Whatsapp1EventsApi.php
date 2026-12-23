<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseMbe2469fe31dac4e5,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1EventsApi extends InfobipSDK
{
    public static function post(
        F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventRequest $body,
        ?Connector $connector = null,
    ): F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseMbe2469fe31dac4e5 {
        /** @var F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseMbe2469fe31dac4e5 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/events',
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
            responses: [200 => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseMbe2469fe31dac4e5::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
