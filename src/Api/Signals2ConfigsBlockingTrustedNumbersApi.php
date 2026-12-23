<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cAddTrustedNumbersRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteTrustedNumbersRequest,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumberCheckResponse,
    N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse
};
use \InfobipSDK\Path\{ConfigIdPath7ae2e5d7, ConfigIdPhoneNumberPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals2ConfigsBlockingTrustedNumbersApi extends InfobipSDK
{
    public static function deleteByConfigId(
        ConfigIdPath7ae2e5d7 $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cDeleteTrustedNumbersRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/signals/2/configs/blocking/{configId}/trusted-numbers',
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConfigId(
        ConfigIdPath7ae2e5d7 $path,
        N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cAddTrustedNumbersRequest $body,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/signals/2/configs/blocking/{configId}/trusted-numbers',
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
            responses: [201 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumbersResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigIdAndPhoneNumber(
        ConfigIdPhoneNumberPath $path,
        ?Connector $connector = null,
    ): N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumberCheckResponse {
        /** @var N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumberCheckResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/signals/2/configs/blocking/{configId}/trusted-numbers/{phoneNumber}',
            path: $path,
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
            responses: [200 => N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cTrustedNumberCheckResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
