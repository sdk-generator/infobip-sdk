<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiError, CampaignBuilderResponse, CampaignBuilderResult, ShortCodeCampaignBuilderRequest,
    TenDlcCampaignBuilderRequest, TollFreeCampaignBuilderRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CampaignBuilderApi extends InfobipSDK
{
    public static function post(
        ShortCodeCampaignBuilderRequest|TenDlcCampaignBuilderRequest|TollFreeCampaignBuilderRequest $body,
        ?Connector $connector = null,
    ): CampaignBuilderResponse {
        /** @var CampaignBuilderResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/campaign-builder',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [202 => CampaignBuilderResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByRequestUuid(
        string $requestUuid,
        ?Connector $connector = null,
    ): CampaignBuilderResult {
        /** @var CampaignBuilderResult $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/campaign-builder/{requestUuid}',
            path: new UriParams(['requestUuid' => $requestUuid]),
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => CampaignBuilderResult::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
