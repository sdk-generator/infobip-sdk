<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cDeliveryReports};
use \InfobipSDK\Query\ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoChingu1ReportsApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery $query = null,
        ?Connector $connector = null,
    ): N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cDeliveryReports {
        /** @var N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cDeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/kakao-chingu/1/reports',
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
            responses: [200 => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cDeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
