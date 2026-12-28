<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2\Campaigns\ByCampaignId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError, CampaignStatsResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatsApi extends InfobipSDK
{
    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): CampaignStatsResponse {
        /** @var CampaignStatsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/campaigns/{campaignId}/stats',
            path: new UriParams(['campaignId' => $campaignId]),
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => CampaignStatsResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
