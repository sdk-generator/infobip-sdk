<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181DeliveryReports};
use \InfobipSDK\Query\ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Instagram1ReportsApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery $query = null,
        ?Connector $connector = null,
    ): N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181DeliveryReports {
        /** @var N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181DeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/instagram/1/reports',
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
            responses: [200 => N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181DeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
