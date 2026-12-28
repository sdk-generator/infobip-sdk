<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, BulkRescheduleRequest, BulkRescheduleResponse, BulkScheduleResponse, WhatsappApiException
};
use \InfobipSDK\Query\Email\Resource1\Bulks\{Get, Put};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulksApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): BulkScheduleResponse {
        /** @var BulkScheduleResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/bulks',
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
            responses: [200 => BulkScheduleResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put $query,
        BulkRescheduleRequest $body,
        ?Connector $connector = null,
    ): BulkRescheduleResponse {
        /** @var BulkRescheduleResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/email/1/bulks',
            query: $query,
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
            responses: [200 => BulkRescheduleResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 409 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
