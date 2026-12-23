<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI;
use \InfobipSDK\DTO\ApiError;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Platform1OpenapiApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI {
        /** @var D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/platform/1/openapi',
            auth: [],
            responses: [200 => D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByProduct(
        string $product,
        ?Connector $connector = null,
    ): D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI {
        /** @var D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/platform/1/openapi/{product}',
            path: new UriParams(['product' => $product]),
            auth: [],
            responses: [200 => D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dOpenAPI::class, 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
