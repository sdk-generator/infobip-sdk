<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreStatsResponse
};
use \InfobipSDK\Query\VocalizeGetScoreStatsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Vocalize2ScoresStatsApi extends InfobipSDK
{
    public static function get(
        VocalizeGetScoreStatsQuery $query,
        ?Connector $connector = null,
    ): N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreStatsResponse {
        /** @var N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreStatsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/scores/stats',
            query: $query,
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreStatsResponse::class, 400 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
