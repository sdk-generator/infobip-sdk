<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, ApiError, CampaignListResponse};
use \InfobipSDK\Query\VocalizeGetMyCampaignsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Vocalize2CampaignsMeApi extends InfobipSDK
{
    public static function get(
        ?VocalizeGetMyCampaignsQuery $query = null,
        ?Connector $connector = null,
    ): CampaignListResponse {
        /** @var CampaignListResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/campaigns/me',
            query: $query,
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => CampaignListResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
