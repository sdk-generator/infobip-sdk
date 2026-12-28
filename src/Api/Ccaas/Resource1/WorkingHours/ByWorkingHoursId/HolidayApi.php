<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\WorkingHours\ByWorkingHoursId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, HolidaysApiModel, StatusCodeResponse, WorkingHoursApiResponse};
use \InfobipSDK\Path\Ccaas\Resource1\WorkingHours\ByWorkingHoursId\Holiday;
use \InfobipSDK\Path\Ccaas\Resource1\WorkingHours\ByWorkingHoursId\Holiday\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class HolidayApi extends InfobipSDK
{
    public static function postByWorkingHoursId(
        Holiday $path,
        HolidaysApiModel $body,
        ?Connector $connector = null,
    ): WorkingHoursApiResponse {
        /** @var WorkingHoursApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/working-hours/{workingHoursId}/holiday',
            path: $path,
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => WorkingHoursApiResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByWorkingHoursIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/1/working-hours/{workingHoursId}/holiday/{id}',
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
            responses: [200 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
