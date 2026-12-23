<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryPageApiResponse
};
use \InfobipSDK\Path\PersonIdPathd5fc2069;
use \InfobipSDK\Query\GetPersonMemoriesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Context1MemoriesPersonApi extends InfobipSDK
{
    public static function getByPersonId(
        PersonIdPathd5fc2069 $path,
        ?GetPersonMemoriesQuery $query = null,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryPageApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryPageApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/memories/person/{personId}',
            path: $path,
            query: $query,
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
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryPageApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
