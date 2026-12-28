<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException as DTOsApiException, CountResponse};
use \InfobipSDK\DTOs\Catalogs\Resource1\Catalogs\Get\ApiException;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class CountApi extends InfobipSDK
{
    public static function getByCatalogId(
        int $catalogId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CountResponse|ResponseInterface {
        $connector = self::connection($connector);
        /** @var CountResponse|ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/catalogs/1/catalogs/{catalogId}/items/count',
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
            responses: [200 => ['application/json' => CountResponse::class, 'application/xml' => ResponseInterface::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 401 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 403 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ResponseInterface::class], 429 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class], 500 => ['application/json' => DTOsApiException::class, 'application/xml' => DTOsApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
