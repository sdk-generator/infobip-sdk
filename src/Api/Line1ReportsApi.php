<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryReports};
use \InfobipSDK\Query\ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Line1ReportsApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery $query = null,
        ?Connector $connector = null,
    ): N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryReports {
        /** @var N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/line/1/reports',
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
            responses: [200 => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
