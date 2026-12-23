<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cDeliveryReports};
use \InfobipSDK\Query\ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Tiktok1ReportsApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery $query = null,
        ?Connector $connector = null,
    ): E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cDeliveryReports {
        /** @var E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cDeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tiktok/1/reports',
            query: $query,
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
            responses: [200 => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cDeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
