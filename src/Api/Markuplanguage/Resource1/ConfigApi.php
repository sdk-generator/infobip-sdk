<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Markuplanguage\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiError, ApiException, MarkupLanguageConfigRequest, MarkupLanguageConfigResponse, MarkupLanguageConfigResponsePage
};
use \InfobipSDK\Query\Markuplanguage\Resource1\Config\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConfigApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): MarkupLanguageConfigResponsePage {
        /** @var MarkupLanguageConfigResponsePage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/markuplanguage/1/config',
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
            responses: [200 => MarkupLanguageConfigResponsePage::class, 400 => ApiError::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        MarkupLanguageConfigRequest $body,
        ?Connector $connector = null,
    ): MarkupLanguageConfigResponse {
        /** @var MarkupLanguageConfigResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/markuplanguage/1/config',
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
            responses: [201 => MarkupLanguageConfigResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByConfigId(
        string $configId,
        ?Connector $connector = null,
    ): MarkupLanguageConfigResponse {
        /** @var MarkupLanguageConfigResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/markuplanguage/1/config/{configId}',
            path: new UriParams(['configId' => $configId]),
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
            responses: [200 => MarkupLanguageConfigResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiError::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConfigId(
        string $configId,
        ?Connector $connector = null,
    ): MarkupLanguageConfigResponse {
        /** @var MarkupLanguageConfigResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/markuplanguage/1/config/{configId}',
            path: new UriParams(['configId' => $configId]),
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
            responses: [200 => MarkupLanguageConfigResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiError::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByConfigId(
        string $configId,
        MarkupLanguageConfigRequest $body,
        ?Connector $connector = null,
    ): MarkupLanguageConfigResponse {
        /** @var MarkupLanguageConfigResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/markuplanguage/1/config/{configId}',
            path: new UriParams(['configId' => $configId]),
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
            responses: [200 => MarkupLanguageConfigResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiError::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
