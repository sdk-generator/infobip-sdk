<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig,
    B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfigRequest,
    D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707CallLinkConfigPage,
    E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException
};
use \InfobipSDK\Query\PageSizeQuery1c6360ed;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CallLink1ConfigsApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQuery1c6360ed $query = null,
        ?Connector $connector = null,
    ): D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707CallLinkConfigPage {
        /** @var D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707CallLinkConfigPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/call-link/1/configs',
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
            responses: [200 => D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707CallLinkConfigPage::class, 400 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfigRequest $body,
        ?Connector $connector = null,
    ): B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig {
        /** @var B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/call-link/1/configs',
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
            responses: [201 => B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig::class, 400 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig {
        /** @var B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/call-link/1/configs/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig {
        /** @var B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/call-link/1/configs/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfigRequest $body,
        ?Connector $connector = null,
    ): B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig {
        /** @var B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/call-link/1/configs/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig::class, 400 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfigRequest $body,
        ?Connector $connector = null,
    ): B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig {
        /** @var B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/call-link/1/configs/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfig::class, 400 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
