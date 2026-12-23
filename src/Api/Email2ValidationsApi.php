<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiBulkRequest,
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffBulkResponse,
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponse
};
use \InfobipSDK\Query\GetValidationsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email2ValidationsApi extends InfobipSDK
{
    public static function get(
        ?GetValidationsQuery $query = null,
        ?Connector $connector = null,
    ): N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponse {
        /** @var N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/2/validations',
            query: $query,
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
            responses: [200 => N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiBulkRequest $body,
        ?Connector $connector = null,
    ): N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffBulkResponse {
        /** @var N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffBulkResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/2/validations',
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
            responses: [202 => N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffBulkResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
