<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Mms\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \InfobipSDK\DTOs\ReceiveOutboundMmsMessageDeliveryReports\DeliveryReports;
use \InfobipSDK\Query\Mms\Resource2\Reports\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReportsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): DeliveryReports {
        /** @var DeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mms/2/reports',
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
            responses: [200 => DeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
