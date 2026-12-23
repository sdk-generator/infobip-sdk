<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fHolidaysApiModel,
    N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse,
    N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponse
};
use \InfobipSDK\Path\{IdWorkingHoursIdPath, WorkingHoursIdPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Ccaas1WorkingHoursHolidayApi extends InfobipSDK
{
    public static function postByWorkingHoursId(
        WorkingHoursIdPath $path,
        N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fHolidaysApiModel $body,
        ?Connector $connector = null,
    ): N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponse {
        /** @var N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponse $result */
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
            responses: [200 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponse::class, 400 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByWorkingHoursIdAndId(
        IdWorkingHoursIdPath $path,
        ?Connector $connector = null,
    ): N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse {
        /** @var N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse $result */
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
            responses: [200 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
