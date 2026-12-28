<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Vocalize\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{APIError400, APIError404, ApiError, CampaignCreatePayload};
use \InfobipSDK\DTOs\Vocalize\Resource2\Campaigns\Post\CampaignResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CampaignsApi extends InfobipSDK
{
    public static function post(
        CampaignCreatePayload $body,
        ?Connector $connector = null,
    ): CampaignResponse {
        /** @var CampaignResponse $result */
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
            responses: [201 => CampaignResponse::class, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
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
            responses: [204 => null, 400 => APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): CampaignResponse {
        /** @var CampaignResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/vocalize/2/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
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
