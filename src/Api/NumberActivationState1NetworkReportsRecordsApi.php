<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661PageReports};
use \InfobipSDK\Query\GetSingleReportQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberActivationState1NetworkReportsRecordsApi extends InfobipSDK
{
    public static function getByReportId(
        string $reportId,
        ?GetSingleReportQuery $query = null,
        ?Connector $connector = null,
    ): N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661PageReports {
        /** @var N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661PageReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-activation-state/1/network-reports/{reportId}/records',
            path: new UriParams(['reportId' => $reportId]),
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
            responses: [200 => N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661PageReports::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => stdClass::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
