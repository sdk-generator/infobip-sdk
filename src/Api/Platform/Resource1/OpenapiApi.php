<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Platform\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\OpenAPI;
use \InfobipSDK\DTOs\ApiError;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OpenapiApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): OpenAPI {
        /** @var OpenAPI $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/platform/1/openapi',
            auth: [],
            responses: [200 => OpenAPI::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByProduct(
        string $product,
        ?Connector $connector = null,
    ): OpenAPI {
        /** @var OpenAPI $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/platform/1/openapi/{product}',
            path: new UriParams(['product' => $product]),
            auth: [],
            responses: [200 => OpenAPI::class, 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
