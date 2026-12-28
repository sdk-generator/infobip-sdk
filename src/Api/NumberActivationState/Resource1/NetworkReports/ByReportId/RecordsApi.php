<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberActivationState\Resource1\NetworkReports\ByReportId;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PageReports};
use \InfobipSDK\Query\NumberActivationState\Resource1\NetworkReports\ByReportId\Records\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RecordsApi extends InfobipSDK
{
    public static function getByReportId(
        string $reportId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): PageReports {
        /** @var PageReports $result */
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
            responses: [200 => PageReports::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => stdClass::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
