<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignCreatePayload,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Vocalize2CampaignsApi extends InfobipSDK
{
    public static function post(
        N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignCreatePayload $body,
        ?Connector $connector = null,
    ): N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse {
        /** @var N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/vocalize/2/campaigns',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [201 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse::class, 400 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/vocalize/2/campaigns/{campaignId}',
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

    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse {
        /** @var N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse::class, 400 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
