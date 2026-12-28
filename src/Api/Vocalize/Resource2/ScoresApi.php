<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError, ScoreBase, ScoreResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ScoresApi extends InfobipSDK
{
    public static function put(
        ScoreBase $body,
        ?Connector $connector = null,
    ): ScoreResponse {
        /** @var ScoreResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/vocalize/2/scores',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ScoreResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
