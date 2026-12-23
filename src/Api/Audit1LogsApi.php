<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\SearchAuditLogsResponse200;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\Query\ActionDescriptionFromIpAddressItemLimitToUserKeyQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Audit1LogsApi extends InfobipSDK
{
    public static function get(
        ?ActionDescriptionFromIpAddressItemLimitToUserKeyQuery $query = null,
        ?Connector $connector = null,
    ): SearchAuditLogsResponse200 {
        /** @var SearchAuditLogsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/audit/1/logs',
            query: $query,
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
            ],
            responses: [200 => SearchAuditLogsResponse200::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
