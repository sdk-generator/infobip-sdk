<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Campaigns;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, TollFreeUnifiedNumberCampaignApiModel, WhatsappApiException};
use \InfobipSDK\Headers\NumberRegistration\Resource1\Campaigns\TollFree\Post\Response201;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TollFreeApi extends InfobipSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function post(
        TollFreeUnifiedNumberCampaignApiModel $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): TollFreeUnifiedNumberCampaignApiModel {
        /** @var TollFreeUnifiedNumberCampaignApiModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/campaigns/toll-free',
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
            responses: [201 => TollFreeUnifiedNumberCampaignApiModel::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
