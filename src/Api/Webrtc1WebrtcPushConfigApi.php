<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException,
    N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationPageResponse,
    N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationRequest,
    N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse
};
use \InfobipSDK\Query\GetPushConfigurationsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Webrtc1WebrtcPushConfigApi extends InfobipSDK
{
    public static function get(
        GetPushConfigurationsQuery $query,
        ?Connector $connector = null,
    ): N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationPageResponse {
        /** @var N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/webrtc/1/webrtc-push-config',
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
            responses: [200 => N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationPageResponse::class, 400 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationRequest $body,
        ?Connector $connector = null,
    ): N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse {
        /** @var N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/webrtc/1/webrtc-push-config',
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
            responses: [200 => N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse::class, 400 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/webrtc/1/webrtc-push-config/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => null, 204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse {
        /** @var N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/webrtc/1/webrtc-push-config/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse::class, 400 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationRequest $body,
        ?Connector $connector = null,
    ): N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse {
        /** @var N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/webrtc/1/webrtc-push-config/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse::class, 400 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationRequest $body,
        ?Connector $connector = null,
    ): N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse {
        /** @var N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/webrtc/1/webrtc-push-config/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationResponse::class, 400 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N394de68b2af4916e47f48a4cc3026c2ec4c22342d1304c00a584d14a92a333c1ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
