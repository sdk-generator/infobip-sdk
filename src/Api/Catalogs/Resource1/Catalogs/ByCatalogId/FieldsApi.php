<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Catalogs\Resource1\Catalogs\ByCatalogId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{CatalogFieldDtoArray, CreateCatalogFieldDtoArray};
use \InfobipSDK\DTOs\{ApiException as DTOsApiException, CatalogFieldDto, CountResponse, UpdateCatalogFieldDto};
use \InfobipSDK\DTOs\Catalogs\Resource1\Catalogs\Get\ApiException;
use \InfobipSDK\Path\Catalogs\Resource1\Catalogs\ByCatalogId\Fields\ByFieldId;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class FieldsApi extends InfobipSDK
{
    public static function getByCatalogId(
        int $catalogId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogFieldDtoArray|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogFieldDtoArray|ResponseInterface $result */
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
            responses: [200 => ['application/json' => CatalogFieldDtoArray::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByCatalogId(
        int $catalogId,
        CreateCatalogFieldDtoArray $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogFieldDtoArray|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogFieldDtoArray|ResponseInterface $result */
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
            responses: [200 => ['application/json' => CatalogFieldDtoArray::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCatalogIdAndFieldId(
        ByFieldId $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CountResponse|ResponseInterface $result */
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCatalogIdAndFieldId(
        ByFieldId $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogFieldDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogFieldDto|ResponseInterface $result */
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
            responses: [200 => ['application/json' => CatalogFieldDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCatalogIdAndFieldId(
        ByFieldId $path,
        UpdateCatalogFieldDto $body,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CatalogFieldDto|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CatalogFieldDto|ResponseInterface $result */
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
            responses: [200 => ['application/json' => CatalogFieldDto::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
