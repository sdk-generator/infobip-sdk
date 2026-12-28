<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Campaigns\ByCampaignId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, UpdateCampaignRegistrationRequest, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UpdateRegistrationApi extends InfobipSDK
{
    public static function postByCampaignId(
        string $campaignId,
        UpdateCampaignRegistrationRequest $body,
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
            responses: [202 => null, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
