<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Catalogs\Resource1\Catalogs\ByCatalogId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{
    CatalogItemDtoArray, CatalogValueDtoArray, CreateCatalogItemDtoArray, UpdateCatalogValueDtoArray
};
use \InfobipSDK\DTOs\{ApiException as DTOsApiException, CatalogItemDto, CountResponse, PageResponseDto};
use \InfobipSDK\DTOs\Catalogs\Resource1\Catalogs\Get\ApiException;
use \InfobipSDK\Path\Catalogs\Resource1\Catalogs\ByCatalogId\Items\ByItemId;
use \InfobipSDK\Query\Catalogs\Resource1\Catalogs\ByCatalogId\Items\{Delete, Get, Patch};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ItemsApi extends InfobipSDK
{
    public static function deleteByCatalogId(
        int $catalogId,
        Delete $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CountResponse|ResponseInterface $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/catalogs/1/catalogs/{catalogId}/items',
            path: new UriParams(['catalogId' => $catalogId]),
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCatalogId(
        int $catalogId,
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PageResponseDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var PageResponseDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs/{catalogId}/items',
            path: new UriParams(['catalogId' => $catalogId]),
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

    public static function patchByCatalogId(
        int $catalogId,
        Patch $query,
        UpdateCatalogValueDtoArray $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CountResponse|ResponseInterface $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/catalogs/1/catalogs/{catalogId}/items',
            path: new UriParams(['catalogId' => $catalogId]),
            query: $query,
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByCatalogId(
        int $catalogId,
        CreateCatalogItemDtoArray $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogItemDtoArray|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogItemDtoArray|ResponseInterface $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/catalogs/1/catalogs/{catalogId}/items',
            path: new UriParams(['catalogId' => $catalogId]),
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
            responses: [200 => ['application/json' => CatalogItemDtoArray::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCatalogIdAndItemId(
        ByItemId $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CountResponse|ResponseInterface $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/catalogs/1/catalogs/{catalogId}/items/{itemId}',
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
            stream: true,
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCatalogIdAndItemId(
        ByItemId $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogItemDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogItemDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs/{catalogId}/items/{itemId}',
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
            stream: true,
            responses: [200 => ['application/json' => CatalogItemDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCatalogIdAndItemId(
        ByItemId $path,
        UpdateCatalogValueDtoArray $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogValueDtoArray|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogValueDtoArray|ResponseInterface $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/catalogs/1/catalogs/{catalogId}/items/{itemId}',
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
            stream: true,
            responses: [200 => ['application/json' => CatalogValueDtoArray::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
