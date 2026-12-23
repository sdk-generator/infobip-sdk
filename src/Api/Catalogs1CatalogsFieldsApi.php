<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{CreateCatalogFieldsBody, CreateCatalogFieldsResponse200, GetCatalogFieldsResponse200};
use \InfobipSDK\DTO\{
    ApiException, E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto,
    E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse,
    E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebUpdateCatalogFieldDto,
    N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException
};
use \InfobipSDK\Path\CatalogIdFieldIdPath;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Catalogs1CatalogsFieldsApi extends InfobipSDK
{
    public static function getByCatalogId(
        int $catalogId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetCatalogFieldsResponse200|ResponseInterface {
        $connector = self::connection($connector);
        /** @var GetCatalogFieldsResponse200|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs/{catalogId}/fields',
            path: new UriParams(['catalogId' => $catalogId]),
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
            responses: [200 => ['application/json' => GetCatalogFieldsResponse200::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByCatalogId(
        int $catalogId,
        CreateCatalogFieldsBody $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CreateCatalogFieldsResponse200|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CreateCatalogFieldsResponse200|ResponseInterface $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/catalogs/1/catalogs/{catalogId}/fields',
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
            responses: [200 => ['application/json' => CreateCatalogFieldsResponse200::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCatalogIdAndFieldId(
        CatalogIdFieldIdPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse|ResponseInterface $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/catalogs/1/catalogs/{catalogId}/fields/{fieldId}',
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCatalogIdAndFieldId(
        CatalogIdFieldIdPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs/{catalogId}/fields/{fieldId}',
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCatalogIdAndFieldId(
        CatalogIdFieldIdPath $path,
        E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebUpdateCatalogFieldDto $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto|ResponseInterface $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/catalogs/1/catalogs/{catalogId}/fields/{fieldId}',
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
