<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, AppealRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1CampaignsAppealApi extends InfobipSDK
{
    public static function postByCampaignId(
        string $campaignId,
        AppealRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/number-registration/1/campaigns/{campaignId}/appeal',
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
            responses: [204 => null, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
