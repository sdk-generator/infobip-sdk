<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Audit\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\SearchResultArray;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\Query\Audit\Resource1\Logs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): SearchResultArray {
        /** @var SearchResultArray $result */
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
            responses: [200 => SearchResultArray::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
