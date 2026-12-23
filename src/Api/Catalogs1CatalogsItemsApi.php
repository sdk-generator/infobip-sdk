<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{AddItemsBody, AddItemsResponse200, PatchItemBody, PatchItemResponse200, PatchItemsBody};
use \InfobipSDK\DTOs\{ApiException, ApiException2, CatalogItemDto, CountResponse, PageResponseDto};
use \InfobipSDK\Path\CatalogIdItemIdPath;
use \InfobipSDK\Query\{GetItemsQuery, QueryFilterQuery};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Catalogs1CatalogsItemsApi extends InfobipSDK
{
    public static function deleteByCatalogId(
        int $catalogId,
        QueryFilterQuery $query,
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCatalogId(
        int $catalogId,
        ?GetItemsQuery $query = null,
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
            responses: [200 => ['application/json' => PageResponseDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCatalogId(
        int $catalogId,
        QueryFilterQuery $query,
        PatchItemsBody $body,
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByCatalogId(
        int $catalogId,
        AddItemsBody $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): AddItemsResponse200|ResponseInterface {
        $connector = self::connection($connector);
        /** @var AddItemsResponse200|ResponseInterface $result */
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
            responses: [200 => ['application/json' => AddItemsResponse200::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCatalogIdAndItemId(
        CatalogIdItemIdPath $path,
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCatalogIdAndItemId(
        CatalogIdItemIdPath $path,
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
            responses: [200 => ['application/json' => CatalogItemDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCatalogIdAndItemId(
        CatalogIdItemIdPath $path,
        PatchItemBody $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PatchItemResponse200|ResponseInterface {
        $connector = self::connection($connector);
        /** @var PatchItemResponse200|ResponseInterface $result */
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
            responses: [200 => ['application/json' => PatchItemResponse200::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException2::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
