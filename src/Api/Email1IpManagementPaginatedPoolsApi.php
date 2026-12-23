<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, GetAllIpPoolsPaginatedResponse200};
use \InfobipSDK\Query\PageSizeQueryfc0935a2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1IpManagementPaginatedPoolsApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQueryfc0935a2 $query = null,
        ?Connector $connector = null,
    ): GetAllIpPoolsPaginatedResponse200 {
        /** @var GetAllIpPoolsPaginatedResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/ip-management/paginated/pools',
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
            responses: [200 => GetAllIpPoolsPaginatedResponse200::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
