<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Platform\Resource1\Openapi;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, AvailableProducts};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AvailableProductsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): AvailableProducts {
        /** @var AvailableProducts $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/platform/1/openapi/available-products',
            auth: [],
            responses: [200 => AvailableProducts::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
