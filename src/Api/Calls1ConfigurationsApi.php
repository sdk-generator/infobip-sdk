<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bCallsConfigurationPage,
    N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationCreateRequest,
    N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse,
    N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationUpdateRequest
};
use \InfobipSDK\Query\PageSizeQuery1c6360ed;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1ConfigurationsApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQuery1c6360ed $query = null,
        ?Connector $connector = null,
    ): F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bCallsConfigurationPage {
        /** @var F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bCallsConfigurationPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/configurations',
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
            responses: [200 => F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bCallsConfigurationPage::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationCreateRequest $body,
        ?Connector $connector = null,
    ): N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse {
        /** @var N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/configurations',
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
            responses: [201 => N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCallsConfigurationId(
        string $callsConfigurationId,
        ?Connector $connector = null,
    ): N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse {
        /** @var N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/configurations/{callsConfigurationId}',
            path: new UriParams(['callsConfigurationId' => $callsConfigurationId]),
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
            responses: [200 => N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCallsConfigurationId(
        string $callsConfigurationId,
        ?Connector $connector = null,
    ): N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse {
        /** @var N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/configurations/{callsConfigurationId}',
            path: new UriParams(['callsConfigurationId' => $callsConfigurationId]),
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
            responses: [200 => N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCallsConfigurationId(
        string $callsConfigurationId,
        N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationUpdateRequest $body,
        ?Connector $connector = null,
    ): N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse {
        /** @var N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/configurations/{callsConfigurationId}',
            path: new UriParams(['callsConfigurationId' => $callsConfigurationId]),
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
            responses: [200 => N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
