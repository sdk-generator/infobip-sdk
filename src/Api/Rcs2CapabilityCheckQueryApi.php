<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, CapabilityCheckSyncRequest, CapabilityCheckSyncResponse};
use \InfobipSDK\Enums\CapabilityCheckRcsDestinationsQueryContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Rcs2CapabilityCheckQueryApi extends InfobipSDK
{
    public static function post(
        CapabilityCheckSyncRequest $body,
        ?CapabilityCheckRcsDestinationsQueryContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CapabilityCheckSyncResponse {
        $connector = self::connection($connector);
        /** @var CapabilityCheckSyncResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rcs/2/capability-check/query',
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
            responses: [200 => ['application/json' => CapabilityCheckSyncResponse::class, 'application/xml' => CapabilityCheckSyncResponse::class], 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
