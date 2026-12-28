<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Sms\Resource1\Bulks;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, UpdateStatusRequest, WhatsappApiException};
use \InfobipSDK\DTOs\Sms\Resource1\Bulks\Status\Get\BulkStatusResponse;
use \InfobipSDK\Enums\Sms\Resource1\Bulks\Status\Put\ContentType;
use \InfobipSDK\Query\Sms\Resource1\Bulks\Status\{Get, Put};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class StatusApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/bulks/status',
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
            responses: [200 => ['application/json' => BulkStatusResponse::class, 'application/xml' => BulkStatusResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put $query,
        UpdateStatusRequest $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/sms/1/bulks/status',
            query: $query,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => BulkStatusResponse::class, 'application/xml' => BulkStatusResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
