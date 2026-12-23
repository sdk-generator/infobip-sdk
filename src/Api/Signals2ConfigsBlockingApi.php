<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateBlockingConfigRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdateBlockingConfigRequest
};
use \InfobipSDK\Query\PageSizeQuery620bafa2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals2ConfigsBlockingApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQuery620bafa2 $query = null,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/signals/2/configs/blocking',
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdateBlockingConfigRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/signals/2/configs/blocking',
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateBlockingConfigRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/signals/2/configs/blocking',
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
            responses: [201 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigListResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
