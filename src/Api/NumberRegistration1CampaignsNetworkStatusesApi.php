<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\GetCampaignNetworkStatusesResponse200;
use \InfobipSDK\DTOs\ApiException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1CampaignsNetworkStatusesApi extends InfobipSDK
{
    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): GetCampaignNetworkStatusesResponse200 {
        /** @var GetCampaignNetworkStatusesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/campaigns/{campaignId}/network-statuses',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [200 => GetCampaignNetworkStatusesResponse200::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
