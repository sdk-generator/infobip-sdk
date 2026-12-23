<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsRequestEnvelope,
    N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsResponseEnvelope
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms3MessagesApi extends InfobipSDK
{
    public static function post(
        N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsRequestEnvelope $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsResponseEnvelope {
        $connector = self::connection($connector);
        /** @var N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsResponseEnvelope $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/sms/3/messages',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsResponseEnvelope::class, 'application/xml' => N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsResponseEnvelope::class], 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
