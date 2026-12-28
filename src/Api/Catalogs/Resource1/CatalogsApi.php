<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Catalogs\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException as DTOsApiException, CatalogDto, CountResponse, CreateCatalogDto, PageResponseDto, UpdateCatalogDto
};
use \InfobipSDK\DTOs\Catalogs\Resource1\Catalogs\Get\ApiException;
use \InfobipSDK\Query\Catalogs\Resource1\Catalogs\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class CatalogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PageResponseDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var PageResponseDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs',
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
            stream: true,
            responses: [200 => ['application/json' => PageResponseDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateCatalogDto $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/catalogs/1/catalogs',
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
            stream: true,
            responses: [200 => ['application/json' => CatalogDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CountResponse|ResponseInterface $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/catalogs/1/catalogs/{id}',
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
            stream: true,
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs/{id}',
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
            stream: true,
            responses: [200 => ['application/json' => CatalogDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        int $id,
        UpdateCatalogDto $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/catalogs/1/catalogs/{id}',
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
            stream: true,
            responses: [200 => ['application/json' => CatalogDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
