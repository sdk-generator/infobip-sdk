<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2\Campaigns\ByCampaignId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ResetApi extends InfobipSDK
{
    public static function deleteByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/vocalize/2/campaigns/{campaignId}/reset',
            path: new UriParams(['campaignId' => $campaignId]),
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [204 => null, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
