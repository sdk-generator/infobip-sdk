<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Signals\Resource2\Configs\Blocking\ByConfigId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiError, CreateDailyLimitsRequest, DailyLimitListResponse, DailyLimitPageResponse, DeleteDailyLimitsRequest,
    DeleteDailyLimitsResponse, UpdateDailyLimitsRequest
};
use \InfobipSDK\Path\Signals\Resource2\Configs\Blocking\ByConfigId\DailyLimits;
use \InfobipSDK\Query\Signals\Resource2\Configs\Blocking\ByConfigId\DailyLimits\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DailyLimitsApi extends InfobipSDK
{
    public static function deleteByConfigId(
        DailyLimits $path,
        DeleteDailyLimitsRequest $body,
        ?Connector $connector = null,
    ): DeleteDailyLimitsResponse {
        /** @var DeleteDailyLimitsResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/signals/2/configs/blocking/{configId}/daily-limits',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => DeleteDailyLimitsResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigId(
        DailyLimits $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): DailyLimitPageResponse {
        /** @var DailyLimitPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/signals/2/configs/blocking/{configId}/daily-limits',
            path: $path,
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => DailyLimitPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConfigId(
        DailyLimits $path,
        UpdateDailyLimitsRequest $body,
        ?Connector $connector = null,
    ): DailyLimitListResponse {
        /** @var DailyLimitListResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/signals/2/configs/blocking/{configId}/daily-limits',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => DailyLimitListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConfigId(
        DailyLimits $path,
        CreateDailyLimitsRequest $body,
        ?Connector $connector = null,
    ): DailyLimitListResponse {
        /** @var DailyLimitListResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/signals/2/configs/blocking/{configId}/daily-limits',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [201 => DailyLimitListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
