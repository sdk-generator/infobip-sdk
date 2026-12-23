<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto,
    E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse,
    E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCreateCatalogDto,
    E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebPageResponseDto,
    E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebUpdateCatalogDto,
    N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException
};
use \InfobipSDK\Query\GetCatalogsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Catalogs1CatalogsApi extends InfobipSDK
{
    public static function get(
        ?GetCatalogsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebPageResponseDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebPageResponseDto|ResponseInterface $result */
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebPageResponseDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCreateCatalogDto $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto|ResponseInterface $result */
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse|ResponseInterface $result */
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        int $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto|ResponseInterface $result */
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        int $id,
        E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebUpdateCatalogDto $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto|ResponseInterface $result */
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
            responses: [200 => ['application/json' => E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N8107508a6b6ebe39d7ea5cd4a2338a61e45bf1b939b4ec9bc51846ab35de14eaApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
