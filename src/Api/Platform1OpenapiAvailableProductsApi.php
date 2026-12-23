<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dAvailableProducts};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Platform1OpenapiAvailableProductsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dAvailableProducts {
        /** @var D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dAvailableProducts $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/platform/1/openapi/available-products',
            auth: [],
            responses: [200 => D2eeca5070e19d116b5e48cb8dbc21132490d09f32a707af8c36324fa50d906dAvailableProducts::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
