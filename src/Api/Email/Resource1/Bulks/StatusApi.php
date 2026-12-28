<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\Bulks;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkUpdateStatusRequest, BulkUpdateStatusResponse, WhatsappApiException};
use \InfobipSDK\DTOs\Email\Resource1\Bulks\Status\Get\BulkStatusResponse;
use \InfobipSDK\Query\Email\Resource1\Bulks\Status\{Get, Put};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): BulkStatusResponse {
        /** @var BulkStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/bulks/status',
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
            responses: [200 => BulkStatusResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put $query,
        BulkUpdateStatusRequest $body,
        ?Connector $connector = null,
    ): BulkUpdateStatusResponse {
        /** @var BulkUpdateStatusResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/email/1/bulks/status',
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
            responses: [200 => BulkUpdateStatusResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 409 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
