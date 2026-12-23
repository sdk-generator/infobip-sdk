<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, InteractionMemoryPageApiResponse};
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
    ): InteractionMemoryPageApiResponse {
        /** @var InteractionMemoryPageApiResponse $result */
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
            responses: [200 => InteractionMemoryPageApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
