<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    AddTrustedNumbersRequest, ApiError, DeleteTrustedNumbersRequest, TrustedNumberCheckResponse, TrustedNumbersResponse
};
use \InfobipSDK\Path\{ConfigIdPath7ae2e5d7, ConfigIdPhoneNumberPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals2ConfigsBlockingTrustedNumbersApi extends InfobipSDK
{
    public static function deleteByConfigId(
        ConfigIdPath7ae2e5d7 $path,
        DeleteTrustedNumbersRequest $body,
        ?Connector $connector = null,
    ): TrustedNumbersResponse {
        /** @var TrustedNumbersResponse $result */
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
            responses: [200 => TrustedNumbersResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConfigId(
        ConfigIdPath7ae2e5d7 $path,
        AddTrustedNumbersRequest $body,
        ?Connector $connector = null,
    ): TrustedNumbersResponse {
        /** @var TrustedNumbersResponse $result */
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
            responses: [201 => TrustedNumbersResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigIdAndPhoneNumber(
        ConfigIdPhoneNumberPath $path,
        ?Connector $connector = null,
    ): TrustedNumberCheckResponse {
        /** @var TrustedNumberCheckResponse $result */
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
            responses: [200 => TrustedNumberCheckResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
