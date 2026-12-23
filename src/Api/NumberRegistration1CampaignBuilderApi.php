<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResponse,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResult,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequest,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignBuilderRequest,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaignBuilderRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1CampaignBuilderApi extends InfobipSDK
{
    public static function post(
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequest|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignBuilderRequest|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaignBuilderRequest $body,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResponse {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResponse $result */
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
            responses: [202 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByRequestUuid(
        string $requestUuid,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResult {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResult $result */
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
            responses: [200 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResult::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
