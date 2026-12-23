<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponse
};
use \InfobipSDK\Query\VocalizeGetCampaignLeaderboardQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Vocalize2CampaignsLeaderboardApi extends InfobipSDK
{
    public static function getByCampaignId(
        string $campaignId,
        ?VocalizeGetCampaignLeaderboardQuery $query = null,
        ?Connector $connector = null,
    ): N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponse {
        /** @var N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/campaigns/{campaignId}/leaderboard',
            path: new UriParams(['campaignId' => $campaignId]),
            query: $query,
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponse::class, 400 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
