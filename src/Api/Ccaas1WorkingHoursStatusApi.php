<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse,
    N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursStatusApiResponse
};
use \InfobipSDK\Path\IdPath0a6ac936;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Ccaas1WorkingHoursStatusApi extends InfobipSDK
{
    public static function getById(
        IdPath0a6ac936 $path,
        ?Connector $connector = null,
    ): N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursStatusApiResponse {
        /** @var N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursStatusApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/working-hours/{id}/status',
            path: $path,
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
            responses: [200 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursStatusApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
