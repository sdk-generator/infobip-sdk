<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2\Campaigns\ByCampaignId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError, LeaderboardResponse};
use \InfobipSDK\Query\Vocalize\Resource2\Campaigns\ByCampaignId\Leaderboard\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class LeaderboardApi extends InfobipSDK
{
    public static function getByCampaignId(
        string $campaignId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): LeaderboardResponse {
        /** @var LeaderboardResponse $result */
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
            responses: [200 => LeaderboardResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
