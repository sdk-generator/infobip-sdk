<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource2\CapabilityCheck;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, CapabilityCheckAsyncRequest, CapabilityCheckAsyncResponse};
use \InfobipSDK\Enums\Rcs\Resource2\CapabilityCheck\Notify\Post\ContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class NotifyApi extends InfobipSDK
{
    public static function post(
        CapabilityCheckAsyncRequest $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CapabilityCheckAsyncResponse {
        $connector = self::connection($connector);
        /** @var CapabilityCheckAsyncResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rcs/2/capability-check/notify',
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
            responses: [200 => ['application/json' => CapabilityCheckAsyncResponse::class, 'application/xml' => CapabilityCheckAsyncResponse::class], 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
