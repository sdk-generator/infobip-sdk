<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Context1MemoriesInteractionApi extends InfobipSDK
{
    public static function getByInteractionId(
        string $interactionId,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/memories/interaction/{interactionId}',
            path: new UriParams(['interactionId' => $interactionId]),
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
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
