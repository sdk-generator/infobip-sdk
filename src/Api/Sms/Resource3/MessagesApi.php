<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Sms\Resource3;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, SmsRequestEnvelope, SmsResponseEnvelope};
use \InfobipSDK\Enums\Sms\Resource3\Messages\Post\ContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class MessagesApi extends InfobipSDK
{
    public static function post(
        SmsRequestEnvelope $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): SmsResponseEnvelope {
        $connector = self::connection($connector);
        /** @var SmsResponseEnvelope $result */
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
            responses: [200 => ['application/json' => SmsResponseEnvelope::class, 'application/xml' => SmsResponseEnvelope::class], 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
