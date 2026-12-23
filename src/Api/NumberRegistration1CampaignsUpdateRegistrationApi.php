<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aUpdateCampaignRegistrationRequest,
    N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1CampaignsUpdateRegistrationApi extends InfobipSDK
{
    public static function postByCampaignId(
        string $campaignId,
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aUpdateCampaignRegistrationRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/number-registration/1/campaigns/{campaignId}/update-registration',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [202 => null, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
