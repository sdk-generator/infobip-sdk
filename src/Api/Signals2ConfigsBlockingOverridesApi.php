<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateOverrideRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteOverrideRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteOverrideResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverridePageResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdateOverrideRequest
};
use \InfobipSDK\Path\{ConfigIdPath2a3e4846, ConfigIdPathaa4d680b, ConfigIdPathb7a570c6};
use \InfobipSDK\Query\PageSizeQuery620bafa2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals2ConfigsBlockingOverridesApi extends InfobipSDK
{
    public static function deleteByConfigId(
        ConfigIdPathaa4d680b $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteOverrideRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteOverrideResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteOverrideResponse $result */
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteOverrideResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigId(
        ConfigIdPathb7a570c6 $path,
        ?PageSizeQuery620bafa2 $query = null,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverridePageResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverridePageResponse $result */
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverridePageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConfigId(
        ConfigIdPathaa4d680b $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdateOverrideRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse $result */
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConfigId(
        ConfigIdPath2a3e4846 $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateOverrideRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse $result */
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
            responses: [201 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cOverrideListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
