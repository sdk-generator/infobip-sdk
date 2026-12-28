<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2\Scores;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError, ScoreStatsResponse};
use \InfobipSDK\Query\Vocalize\Resource2\Scores\Stats\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatsApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ScoreStatsResponse {
        /** @var ScoreStatsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/scores/stats',
            query: $query,
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ScoreStatsResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
