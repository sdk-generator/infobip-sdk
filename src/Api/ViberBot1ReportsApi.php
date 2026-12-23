<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryReports};
use \InfobipSDK\Query\ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ViberBot1ReportsApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery $query = null,
        ?Connector $connector = null,
    ): N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryReports {
        /** @var N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/viber-bot/1/reports',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
