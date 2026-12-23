<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponse,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cSearchPersonMemoriesApiRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Context1MemoriesSearchApi extends InfobipSDK
{
    public static function post(
        N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cSearchPersonMemoriesApiRequest $body,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/context/1/memories/search',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
