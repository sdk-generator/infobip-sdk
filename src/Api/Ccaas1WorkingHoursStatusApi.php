<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, StatusCodeResponse, WorkingHoursStatusApiResponse};
use \InfobipSDK\Path\IdPath0a6ac936;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Ccaas1WorkingHoursStatusApi extends InfobipSDK
{
    public static function getById(
        IdPath0a6ac936 $path,
        ?Connector $connector = null,
    ): WorkingHoursStatusApiResponse {
        /** @var WorkingHoursStatusApiResponse $result */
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
            responses: [200 => WorkingHoursStatusApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
