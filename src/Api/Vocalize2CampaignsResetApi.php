<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Vocalize2CampaignsResetApi extends InfobipSDK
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
            responses: [204 => null, 400 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
