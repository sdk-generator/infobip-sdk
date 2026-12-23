<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiError, CreateOverrideRequest, DeleteOverrideRequest, DeleteOverrideResponse, OverrideListResponse,
    OverridePageResponse, UpdateOverrideRequest
};
use \InfobipSDK\Path\{ConfigIdPath2a3e4846, ConfigIdPathaa4d680b, ConfigIdPathb7a570c6};
use \InfobipSDK\Query\PageSizeQuery620bafa2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals2ConfigsBlockingOverridesApi extends InfobipSDK
{
    public static function deleteByConfigId(
        ConfigIdPathaa4d680b $path,
        DeleteOverrideRequest $body,
        ?Connector $connector = null,
    ): DeleteOverrideResponse {
        /** @var DeleteOverrideResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/signals/2/configs/blocking/{configId}/overrides',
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
            responses: [200 => DeleteOverrideResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigId(
        ConfigIdPathb7a570c6 $path,
        ?PageSizeQuery620bafa2 $query = null,
        ?Connector $connector = null,
    ): OverridePageResponse {
        /** @var OverridePageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/signals/2/configs/blocking/{configId}/overrides',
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
            responses: [200 => OverridePageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConfigId(
        ConfigIdPathaa4d680b $path,
        UpdateOverrideRequest $body,
        ?Connector $connector = null,
    ): OverrideListResponse {
        /** @var OverrideListResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/signals/2/configs/blocking/{configId}/overrides',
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
            responses: [200 => OverrideListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConfigId(
        ConfigIdPath2a3e4846 $path,
        CreateOverrideRequest $body,
        ?Connector $connector = null,
    ): OverrideListResponse {
        /** @var OverrideListResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/signals/2/configs/blocking/{configId}/overrides',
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
            responses: [201 => OverrideListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
