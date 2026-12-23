<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateDailyLimitsRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitPageResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteDailyLimitsRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteDailyLimitsResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdateDailyLimitsRequest
};
use \InfobipSDK\Path\{ConfigIdPath4f17295a, ConfigIdPath787d97c5};
use \InfobipSDK\Query\PageSizeQuery620bafa2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals2ConfigsBlockingDailyLimitsApi extends InfobipSDK
{
    public static function deleteByConfigId(
        ConfigIdPath787d97c5 $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteDailyLimitsRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteDailyLimitsResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteDailyLimitsResponse $result */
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteDailyLimitsResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigId(
        ConfigIdPath787d97c5 $path,
        ?PageSizeQuery620bafa2 $query = null,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitPageResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitPageResponse $result */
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConfigId(
        ConfigIdPath787d97c5 $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdateDailyLimitsRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse $result */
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConfigId(
        ConfigIdPath4f17295a $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateDailyLimitsRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse $result */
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
            responses: [201 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDailyLimitListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
