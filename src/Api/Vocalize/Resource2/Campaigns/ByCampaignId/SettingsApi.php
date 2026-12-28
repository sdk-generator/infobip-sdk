<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2\Campaigns\ByCampaignId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError, CampaignSettings};
use \InfobipSDK\DTOs\Vocalize\Resource2\Campaigns\Post\CampaignResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SettingsApi extends InfobipSDK
{
    public static function patchByCampaignId(
        string $campaignId,
        CampaignSettings $body,
        ?Connector $connector = null,
    ): CampaignResponse {
        /** @var CampaignResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/vocalize/2/campaigns/{campaignId}/settings',
            path: new UriParams(['campaignId' => $campaignId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => CampaignResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
